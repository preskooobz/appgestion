<?php

namespace App\Http\Controllers;

use App\Models\CV;
use App\Http\Requests\StoreCVRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CVController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        try {
            $cvs = Auth::user()->cvs()->latest()->get();
            return view('cv.index', compact('cvs'));
        } catch (\Exception $e) {
            Log::error('Erreur index CV', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withErrors(['error' => 'Impossible de charger les CVs.']);
        }
    }

    public function create()
    {
        return view('cv.create');
    }

    public function store(StoreCVRequest $request)
    {
        DB::beginTransaction();
        
        try {
            $validated = $request->validated();

            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');
                $mimeType = $photo->getMimeType();
                $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                
                if (!in_array($mimeType, $allowedMimes)) {
                    throw new \Exception('Type de fichier non autorisé.');
                }
                
                $filename = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                $validated['photo'] = $photo->storeAs('photos', $filename, 'public');
            }

            $cv = Auth::user()->cvs()->create($validated);

            // Experiences
            if ($request->has('experiences')) {
                $experiences = array_slice($request->experiences, 0, 10);
                foreach ($experiences as $index => $exp) {
                    if (!empty($exp['company']) && !empty($exp['position']) && !empty($exp['start_date'])) {
                        $cv->experiences()->create([
                            'company' => strip_tags($exp['company']),
                            'position' => strip_tags($exp['position']),
                            'description' => strip_tags($exp['description'] ?? ''),
                            'start_date' => $exp['start_date'],
                            'end_date' => $exp['end_date'] ?? null,
                            'current' => isset($exp['current']) && $exp['current'] == '1',
                            'order' => $index
                        ]);
                    }
                }
            }

            // Education
            if ($request->has('education')) {
                $education = array_slice($request->education, 0, 10);
                foreach ($education as $index => $edu) {
                    if (!empty($edu['school']) && !empty($edu['degree']) && !empty($edu['start_date'])) {
                        $cv->education()->create([
                            'school' => strip_tags($edu['school']),
                            'degree' => strip_tags($edu['degree']),
                            'field' => strip_tags($edu['field'] ?? ''),
                            'start_date' => $edu['start_date'],
                            'end_date' => $edu['end_date'] ?? null,
                            'current' => false,
                            'order' => $index
                        ]);
                    }
                }
            }

            // Skills
            if ($request->has('skills')) {
                $skills = array_slice($request->skills, 0, 20);
                foreach ($skills as $index => $skill) {
                    if (!empty($skill['name'])) {
                        $cv->skills()->create([
                            'name' => strip_tags($skill['name']),
                            'level' => min(100, max(0, intval($skill['level'] ?? 50))),
                            'category' => strip_tags($skill['category'] ?? ''),
                            'order' => $index
                        ]);
                    }
                }
            }

            // Social Links
            if ($request->has('social_links')) {
                $links = array_slice($request->social_links, 0, 5);
                foreach ($links as $index => $link) {
                    if (!empty($link['url']) && filter_var($link['url'], FILTER_VALIDATE_URL)) {
                        $cv->socialLinks()->create([
                            'platform' => $link['platform'] ?? 'portfolio',
                            'url' => $link['url'],
                            'order' => $index
                        ]);
                    }
                }
            }

            DB::commit();
            
            Log::info('CV créé avec succès', ['user_id' => Auth::id(), 'cv_id' => $cv->id]);
            
            return redirect()->route('cv.show', $cv)->with('success', 'CV créé avec succès!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur création CV', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la création du CV.'])->withInput();
        }
    }

    public function show(CV $cv)
    {
        try {
            $this->authorize('view', $cv);
            return view('cv.show', compact('cv'));
        } catch (\Exception $e) {
            Log::error('Erreur affichage CV', ['error' => $e->getMessage()]);
            return redirect()->route('cv.index')->withErrors(['error' => 'Impossible d\'afficher ce CV.']);
        }
    }

    public function edit(CV $cv)
    {
        try {
            $this->authorize('update', $cv);
            return view('cv.edit', compact('cv'));
        } catch (\Exception $e) {
            Log::error('Erreur édition CV', ['error' => $e->getMessage()]);
            return redirect()->route('cv.index')->withErrors(['error' => 'Impossible de modifier ce CV.']);
        }
    }

    public function update(StoreCVRequest $request, CV $cv)
    {
        $this->authorize('update', $cv);

        DB::beginTransaction();
        
        try {
            $validated = $request->validated();

            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');
                $mimeType = $photo->getMimeType();
                $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                
                if (!in_array($mimeType, $allowedMimes)) {
                    throw new \Exception('Type de fichier non autorisé.');
                }
                
                if ($cv->photo) {
                    Storage::disk('public')->delete($cv->photo);
                }
                
                $filename = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                $validated['photo'] = $photo->storeAs('photos', $filename, 'public');
            }

            $cv->update($validated);

            // Supprimer et recréer les relations
            $cv->experiences()->delete();
            $cv->education()->delete();
            $cv->skills()->delete();
            $cv->socialLinks()->delete();

            // Re-créer (même logique que store)
            if ($request->has('experiences')) {
                $experiences = array_slice($request->experiences, 0, 10);
                foreach ($experiences as $index => $exp) {
                    if (!empty($exp['company']) && !empty($exp['position']) && !empty($exp['start_date'])) {
                        $cv->experiences()->create([
                            'company' => strip_tags($exp['company']),
                            'position' => strip_tags($exp['position']),
                            'description' => strip_tags($exp['description'] ?? ''),
                            'start_date' => $exp['start_date'],
                            'end_date' => $exp['end_date'] ?? null,
                            'current' => isset($exp['current']) && $exp['current'] == '1',
                            'order' => $index
                        ]);
                    }
                }
            }

            if ($request->has('education')) {
                $education = array_slice($request->education, 0, 10);
                foreach ($education as $index => $edu) {
                    if (!empty($edu['school']) && !empty($edu['degree']) && !empty($edu['start_date'])) {
                        $cv->education()->create([
                            'school' => strip_tags($edu['school']),
                            'degree' => strip_tags($edu['degree']),
                            'field' => strip_tags($edu['field'] ?? ''),
                            'start_date' => $edu['start_date'],
                            'end_date' => $edu['end_date'] ?? null,
                            'current' => false,
                            'order' => $index
                        ]);
                    }
                }
            }

            if ($request->has('skills')) {
                $skills = array_slice($request->skills, 0, 20);
                foreach ($skills as $index => $skill) {
                    if (!empty($skill['name'])) {
                        $cv->skills()->create([
                            'name' => strip_tags($skill['name']),
                            'level' => min(100, max(0, intval($skill['level'] ?? 50))),
                            'category' => strip_tags($skill['category'] ?? ''),
                            'order' => $index
                        ]);
                    }
                }
            }

            if ($request->has('social_links')) {
                $links = array_slice($request->social_links, 0, 5);
                foreach ($links as $index => $link) {
                    if (!empty($link['url']) && filter_var($link['url'], FILTER_VALIDATE_URL)) {
                        $cv->socialLinks()->create([
                            'platform' => $link['platform'] ?? 'portfolio',
                            'url' => $link['url'],
                            'order' => $index
                        ]);
                    }
                }
            }

            DB::commit();
            
            Log::info('CV mis à jour', ['user_id' => Auth::id(), 'cv_id' => $cv->id]);
            
            return redirect()->route('cv.show', $cv)->with('success', 'CV mis à jour avec succès!');
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur mise à jour CV', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la mise à jour.'])->withInput();
        }
    }

    public function destroy(CV $cv)
    {
        try {
            $this->authorize('delete', $cv);

            if ($cv->photo) {
                Storage::disk('public')->delete($cv->photo);
            }
            
            $cv->delete();
            
            Log::info('CV supprimé', ['user_id' => Auth::id(), 'cv_id' => $cv->id]);
            
            return redirect()->route('cv.index')->with('success', 'CV supprimé avec succès!');
            
        } catch (\Exception $e) {
            Log::error('Erreur suppression CV', ['error' => $e->getMessage()]);
            return back()->withErrors(['error' => 'Impossible de supprimer le CV.']);
        }
    }

    public function downloadPdf(CV $cv)
    {
        try {
            $this->authorize('view', $cv);

            $pdf = Pdf::loadView('cv.pdf', compact('cv'));
            
            Log::info('PDF téléchargé', ['user_id' => Auth::id(), 'cv_id' => $cv->id]);
            
            return $pdf->download("cv-{$cv->full_name}.pdf");
            
        } catch (\Exception $e) {
            Log::error('Erreur génération PDF', ['error' => $e->getMessage()]);
            return back()->withErrors(['error' => 'Impossible de générer le PDF.']);
        }
    }
}
