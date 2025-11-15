{{-- filepath: c:\xampp\htdocs\appGestion\resources\views\cv\edit.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier CV - CV Builder Pro</title>
    <style>
        :root {
            --primary: #4a90e2;
            --secondary: #2c3e50;
            --bg: #0f141a;
            --bg-light: #1a232d;
            --text: #e6e8eb;
            --accent: #5dade2;
            --success: #10b981;
            --danger: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            padding: 40px 20px;
            color: var(--text);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: var(--bg-light);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            overflow: hidden;
            border: 1px solid rgba(93, 173, 226, 0.2);
        }

        .header {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            padding: 40px;
            text-align: center;
            color: white;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .header p {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .form-content {
            padding: 40px;
        }

        .form-section {
            margin-bottom: 40px;
            padding: 30px;
            background: rgba(26, 35, 45, 0.5);
            border-radius: 16px;
            border-left: 4px solid var(--primary);
            border: 1px solid rgba(93, 173, 226, 0.2);
        }

        .form-section h2 {
            color: var(--accent);
            margin-bottom: 20px;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-description {
            color: #94a3b8;
            margin-bottom: 25px;
            font-size: 14px;
            padding: 12px;
            background: rgba(74, 144, 226, 0.1);
            border-radius: 8px;
            border-left: 3px solid var(--accent);
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            padding: 14px;
            border: 2px solid rgba(93, 173, 226, 0.3);
            border-radius: 12px;
            font-size: 16px;
            font-family: inherit;
            transition: all 0.3s ease;
            background: var(--bg);
            color: var(--text);
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.2);
        }

        .photo-preview-container {
            margin-top: 15px;
        }

        .photo-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--accent);
            box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);
        }

        .current-photo {
            margin-top: 10px;
            padding: 15px;
            background: rgba(74, 144, 226, 0.1);
            border-radius: 8px;
            border: 1px solid var(--accent);
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            margin-top: 10px;
        }

        .file-input-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
            opacity: 0;
        }

        .file-input-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);
        }

        .file-input-label:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(74, 144, 226, 0.4);
        }

        .file-name {
            display: inline-block;
            margin-left: 15px;
            color: var(--accent);
            font-size: 14px;
            font-weight: 600;
        }

        .btn {
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            box-shadow: 0 4px 15px rgba(74, 144, 226, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(74, 144, 226, 0.5);
        }

        .btn-secondary {
            background: var(--secondary);
            color: white;
        }

        .btn-secondary:hover {
            background: #34495e;
        }

        .btn-add {
            background: var(--success);
            color: white;
            margin-top: 15px;
        }

        .btn-add:hover {
            background: #059669;
            transform: scale(1.02);
        }

        .btn-remove {
            background: var(--danger);
            color: white;
            padding: 8px 16px;
            font-size: 14px;
        }

        .btn-remove:hover {
            background: #dc2626;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 40px;
            justify-content: center;
            padding: 30px;
            background: rgba(26, 35, 45, 0.5);
            border-radius: 16px;
            border: 1px solid rgba(93, 173, 226, 0.2);
        }

        .item-container {
            border: 2px solid rgba(93, 173, 226, 0.3);
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 12px;
            background: var(--bg);
            position: relative;
            transition: all 0.3s ease;
        }

        .item-container:hover {
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(74, 144, 226, 0.2);
        }

        .remove-btn-container {
            text-align: right;
            margin-bottom: 15px;
        }

        .error-alert {
            background: rgba(239, 68, 68, 0.2);
            border-left: 4px solid var(--danger);
            border: 1px solid var(--danger);
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error-alert ul {
            list-style: none;
            color: var(--danger);
        }

        @media (max-width: 768px) {
            body {
                padding: 20px 10px;
            }

            .container {
                border-radius: 16px;
            }

            .header h1 {
                font-size: 1.8rem;
            }

            .header p {
                font-size: 0.9rem;
            }

            .form-content {
                padding: 20px;
            }

            .form-section {
                padding: 20px;
                margin-bottom: 25px;
            }

            .form-section h2 {
                font-size: 1.4rem;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .form-group input,
            .form-group textarea,
            .form-group select {
                padding: 12px;
                font-size: 14px;
            }

            .form-actions {
                flex-direction: column;
                padding: 20px;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .item-container {
                padding: 15px;
            }

            .current-photo,
            .photo-preview-container {
                text-align: center;
            }

            .photo-preview {
                width: 100px;
                height: 100px;
            }

            .file-input-wrapper {
                display: block;
                text-align: center;
            }

            .file-input-label {
                display: inline-flex;
                font-size: 14px;
                padding: 10px 20px;
            }

            .file-name {
                display: block;
                margin-left: 0;
                margin-top: 10px;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px 5px;
            }

            .header {
                padding: 25px 20px;
            }

            .header h1 {
                font-size: 1.5rem;
            }

            .header p {
                font-size: 0.85rem;
            }

            .form-content {
                padding: 15px;
            }

            .form-section {
                padding: 15px;
                margin-bottom: 20px;
            }

            .form-section h2 {
                font-size: 1.2rem;
            }

            .section-description {
                font-size: 13px;
                padding: 10px;
            }

            .form-group label {
                font-size: 14px;
            }

            .form-group input,
            .form-group textarea,
            .form-group select {
                padding: 10px;
                font-size: 13px;
            }

            .btn {
                padding: 12px 20px;
                font-size: 14px;
            }

            .btn-add,
            .btn-remove {
                font-size: 13px;
                padding: 8px 16px;
            }

            .photo-preview {
                width: 90px;
                height: 90px;
            }

            .error-alert,
            .current-photo {
                padding: 12px;
                font-size: 13px;
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            .form-row {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (orientation: landscape) and (max-height: 500px) {
            .header {
                padding: 20px;
            }

            .header h1 {
                font-size: 1.5rem;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✏️ Modifier votre CV</h1>
            <p>Mettez à jour vos informations professionnelles</p>
        </div>

        <div class="form-content">
            @if(session('success'))
                <div style="background: rgba(16, 185, 129, 0.2); border-left: 4px solid var(--success); border: 1px solid var(--success); padding: 16px; border-radius: 8px; margin-bottom: 20px;">
                    <span style="color: var(--success);">✅ {{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="error-alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>❌ {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('cv.update', $cv) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Informations personnelles --}}
                <div class="form-section">
                    <h2><span>👤</span> Informations personnelles</h2>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Prénom <span style="color: var(--danger);">*</span></label>
                            <input type="text" name="first_name" value="{{ old('first_name', $cv->first_name) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Nom <span style="color: var(--danger);">*</span></label>
                            <input type="text" name="last_name" value="{{ old('last_name', $cv->last_name) }}" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Email <span style="color: var(--danger);">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $cv->email) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Téléphone</label>
                            <input type="tel" name="phone" value="{{ old('phone', $cv->phone) }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Adresse</label>
                        <textarea name="address" rows="2">{{ old('address', $cv->address) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Photo de profil</label>
                        @if($cv->photo)
                            <div class="current-photo">
                                <p style="color: var(--accent); margin-bottom: 10px; font-weight: 600;">📸 Photo actuelle :</p>
                                <img src="{{ Storage::url($cv->photo) }}" alt="Photo actuelle" class="photo-preview">
                            </div>
                        @endif
                        <div class="file-input-wrapper">
                            <input
                                type="file"
                                name="photo"
                                accept="image/*"
                                id="photoInput"
                                onchange="previewPhoto(event)"
                            >
                            <label for="photoInput" class="file-input-label">
                                📁 Choisir une photo
                            </label>
                            <span class="file-name" id="fileName"></span>
                        </div>
                        <div class="photo-preview-container" id="photoPreviewContainer" style="display: none;">
                            <p style="color: var(--accent); margin-bottom: 10px; font-weight: 600;">Nouvel aperçu :</p>
                            <img id="photoPreview" class="photo-preview" alt="Aperçu">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>À propos de moi</label>
                        <textarea name="about" rows="4">{{ old('about', $cv->about) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Thème <span style="color: var(--danger);">*</span></label>
                        <select name="theme" required>
                            <option value="default" {{ $cv->theme == 'default' ? 'selected' : '' }}>🔵 Bleu professionnel</option>
                            <option value="elegant" {{ $cv->theme == 'elegant' ? 'selected' : '' }}>⚫ Élégant sombre</option>
                            <option value="modern" {{ $cv->theme == 'modern' ? 'selected' : '' }}>🔷 Moderne cyan</option>
                            <option value="creative" {{ $cv->theme == 'creative' ? 'selected' : '' }}>🟣 Créatif violet</option>
                            <option value="minimal" {{ $cv->theme == 'minimal' ? 'selected' : '' }}>⚪ Minimaliste</option>
                        </select>
                    </div>
                </div>

                {{-- Expériences --}}
                <div class="form-section">
                    <h2><span>💼</span> Expériences professionnelles</h2>
                    <div class="section-description">
                        ℹ️ Remplissez l'Entreprise, le Poste et la Date de début pour ajouter une expérience.
                    </div>
                    <div id="experiencesContainer">
                        @forelse($cv->experiences as $index => $exp)
                            <div class="item-container">
                                <div class="remove-btn-container">
                                    <button type="button" class="btn btn-remove" onclick="this.closest('.item-container').remove()">✕ Supprimer</button>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Entreprise</label>
                                        <input type="text" name="experiences[{{ $index }}][company]" value="{{ $exp->company }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Poste</label>
                                        <input type="text" name="experiences[{{ $index }}][position]" value="{{ $exp->position }}">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Date début</label>
                                        <input type="date" name="experiences[{{ $index }}][start_date]" value="{{ $exp->start_date->format('Y-m-d') }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Date fin</label>
                                        <input type="date" name="experiences[{{ $index }}][end_date]" value="{{ $exp->end_date?->format('Y-m-d') }}">
                                    </div>
                                    <div class="form-group">
                                        <label style="flex-direction: row; align-items: center; gap: 10px;">
                                            <input type="checkbox" name="experiences[{{ $index }}][current]" value="1" {{ $exp->current ? 'checked' : '' }}>
                                            Poste actuel
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="experiences[{{ $index }}][description]" rows="3">{{ $exp->description }}</textarea>
                                </div>
                            </div>
                        @empty
                            <p style="color: #94a3b8; text-align: center; padding: 20px;">Aucune expérience. Ajoutez-en une !</p>
                        @endforelse
                    </div>
                    <button type="button" class="btn btn-add" onclick="addExperience()">➕ Ajouter une expérience</button>
                </div>

                {{-- Formation --}}
                <div class="form-section">
                    <h2><span>🎓</span> Formation</h2>
                    <div class="section-description">
                        ℹ️ Remplissez l'École, le Diplôme et la Date de début pour ajouter une formation.
                    </div>
                    <div id="educationContainer">
                        @forelse($cv->education as $index => $edu)
                            <div class="item-container">
                                <div class="remove-btn-container">
                                    <button type="button" class="btn btn-remove" onclick="this.closest('.item-container').remove()">✕ Supprimer</button>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>École/Université</label>
                                        <input type="text" name="education[{{ $index }}][school]" value="{{ $edu->school }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Diplôme</label>
                                        <input type="text" name="education[{{ $index }}][degree]" value="{{ $edu->degree }}">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Domaine</label>
                                        <input type="text" name="education[{{ $index }}][field]" value="{{ $edu->field }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Date début</label>
                                        <input type="date" name="education[{{ $index }}][start_date]" value="{{ $edu->start_date->format('Y-m-d') }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Date fin</label>
                                        <input type="date" name="education[{{ $index }}][end_date]" value="{{ $edu->end_date?->format('Y-m-d') }}">
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p style="color: #94a3b8; text-align: center; padding: 20px;">Aucune formation. Ajoutez-en une !</p>
                        @endforelse
                    </div>
                    <button type="button" class="btn btn-add" onclick="addEducation()">➕ Ajouter une formation</button>
                </div>

                {{-- Compétences --}}
                <div class="form-section">
                    <h2><span>⚡</span> Compétences</h2>
                    <div id="skillsContainer">
                        @forelse($cv->skills as $index => $skill)
                            <div class="item-container">
                                <div class="remove-btn-container">
                                    <button type="button" class="btn btn-remove" onclick="this.closest('.item-container').remove()">✕ Supprimer</button>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Compétence</label>
                                        <input type="text" name="skills[{{ $index }}][name]" value="{{ $skill->name }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Niveau (0-100)</label>
                                        <input type="number" name="skills[{{ $index }}][level]" min="0" max="100" value="{{ $skill->level }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Catégorie</label>
                                        <input type="text" name="skills[{{ $index }}][category]" value="{{ $skill->category }}">
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p style="color: #94a3b8; text-align: center; padding: 20px;">Aucune compétence. Ajoutez-en une !</p>
                        @endforelse
                    </div>
                    <button type="button" class="btn btn-add" onclick="addSkill()">➕ Ajouter une compétence</button>
                </div>

                {{-- Réseaux sociaux --}}
                <div class="form-section">
                    <h2><span>🔗</span> Réseaux sociaux</h2>
                    <div id="socialContainer">
                        @forelse($cv->socialLinks as $index => $link)
                            <div class="item-container">
                                <div class="remove-btn-container">
                                    <button type="button" class="btn btn-remove" onclick="this.closest('.item-container').remove()">✕ Supprimer</button>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Plateforme</label>
                                        <select name="social_links[{{ $index }}][platform]">
                                            <option value="linkedin" {{ $link->platform == 'linkedin' ? 'selected' : '' }}>LinkedIn</option>
                                            <option value="github" {{ $link->platform == 'github' ? 'selected' : '' }}>GitHub</option>
                                            <option value="twitter" {{ $link->platform == 'twitter' ? 'selected' : '' }}>Twitter</option>
                                            <option value="portfolio" {{ $link->platform == 'portfolio' ? 'selected' : '' }}>Portfolio</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>URL</label>
                                        <input type="url" name="social_links[{{ $index }}][url]" value="{{ $link->url }}">
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p style="color: #94a3b8; text-align: center; padding: 20px;">Aucun lien. Ajoutez-en un !</p>
                        @endforelse
                    </div>
                    <button type="button" class="btn btn-add" onclick="addSocial()">➕ Ajouter un lien</button>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Enregistrer les modifications</button>
                    <a href="{{ route('cv.show', $cv) }}" class="btn btn-secondary">❌ Annuler</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        let expCount = {{ $cv->experiences->count() }};
        let eduCount = {{ $cv->education->count() }};
        let skillCount = {{ $cv->skills->count() }};
        let socialCount = {{ $cv->socialLinks->count() }};

        function previewPhoto(event) {
            const file = event.target.files[0];
            if (file) {
                // Afficher le nom du fichier
                document.getElementById('fileName').textContent = file.name;

                // Prévisualiser l'image
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('photoPreview');
                    const container = document.getElementById('photoPreviewContainer');
                    preview.src = e.target.result;
                    container.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        }

        function addExperience() {
            const container = document.getElementById('experiencesContainer');
            const html = `
                <div class="item-container">
                    <div class="remove-btn-container">
                        <button type="button" class="btn btn-remove" onclick="this.closest('.item-container').remove()">✕ Supprimer</button>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Entreprise</label>
                            <input type="text" name="experiences[${expCount}][company]">
                        </div>
                        <div class="form-group">
                            <label>Poste</label>
                            <input type="text" name="experiences[${expCount}][position]">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Date début</label>
                            <input type="date" name="experiences[${expCount}][start_date]">
                        </div>
                        <div class="form-group">
                            <label>Date fin</label>
                            <input type="date" name="experiences[${expCount}][end_date]">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="experiences[${expCount}][description]" rows="3"></textarea>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            expCount++;
        }

        function addEducation() {
            const container = document.getElementById('educationContainer');
            const html = `
                <div class="item-container">
                    <div class="remove-btn-container">
                        <button type="button" class="btn btn-remove" onclick="this.closest('.item-container').remove()">✕ Supprimer</button>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>École/Université</label>
                            <input type="text" name="education[${eduCount}][school]">
                        </div>
                        <div class="form-group">
                            <label>Diplôme</label>
                            <input type="text" name="education[${eduCount}][degree]">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Date début</label>
                            <input type="date" name="education[${eduCount}][start_date]">
                        </div>
                        <div class="form-group">
                            <label>Date fin</label>
                            <input type="date" name="education[${eduCount}][end_date]">
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            eduCount++;
        }

        function addSkill() {
            const container = document.getElementById('skillsContainer');
            const html = `
                <div class="item-container">
                    <div class="remove-btn-container">
                        <button type="button" class="btn btn-remove" onclick="this.closest('.item-container').remove()">✕ Supprimer</button>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Compétence</label>
                            <input type="text" name="skills[${skillCount}][name]">
                        </div>
                        <div class="form-group">
                            <label>Niveau (0-100)</label>
                            <input type="number" name="skills[${skillCount}][level]" min="0" max="100" value="50">
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            skillCount++;
        }

        function addSocial() {
            const container = document.getElementById('socialContainer');
            const html = `
                <div class="item-container">
                    <div class="remove-btn-container">
                        <button type="button" class="btn btn-remove" onclick="this.closest('.item-container').remove()">✕ Supprimer</button>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Plateforme</label>
                            <select name="social_links[${socialCount}][platform]">
                                <option value="linkedin">LinkedIn</option>
                                <option value="github">GitHub</option>
                                <option value="twitter">Twitter</option>
                                <option value="portfolio">Portfolio</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>URL</label>
                            <input type="url" name="social_links[${socialCount}][url]">
                        </div>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            socialCount++;
        }
    </script>
</body>
</html>
