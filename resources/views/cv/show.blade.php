{{-- filepath: c:\xampp\htdocs\appGestion\resources\views\cv\show.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - {{ $cv->full_name }}</title>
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

        [data-theme="default"] {
            --theme-primary: #4a90e2;
            --theme-secondary: #5dade2;
        }

        [data-theme="elegant"] {
            --theme-primary: #2c3e50;
            --theme-secondary: #34495e;
        }

        [data-theme="modern"] {
            --theme-primary: #0dcaf0;
            --theme-secondary: #6366f1;
        }

        [data-theme="creative"] {
            --theme-primary: #8b5cf6;
            --theme-secondary: #ec4899;
        }

        [data-theme="minimal"] {
            --theme-primary: #64748b;
            --theme-secondary: #94a3b8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: var(--bg);
            padding: 20px;
            color: var(--text);
        }

        .cv-container {
            max-width: 900px;
            margin: 0 auto;
            background: var(--bg-light);
            box-shadow: 0 0 40px rgba(0,0,0,0.5);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(93, 173, 226, 0.2);
        }

        .cv-header {
            background: linear-gradient(135deg, var(--theme-primary), var(--theme-secondary));
            color: white;
            padding: 50px 40px;
            text-align: center;
            position: relative;
        }

        .cv-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--theme-primary), var(--theme-secondary));
        }

        .cv-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            margin-bottom: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            opacity: 0;
            animation: fadeIn 0.5s ease forwards;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }

        .cv-avatar-placeholder {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--theme-primary), var(--theme-secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
            font-weight: 700;
            border: 5px solid white;
            margin: 0 auto 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            animation: fadeIn 0.5s ease forwards;
        }

        .photo-loading {
            position: relative;
        }

        .photo-loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 40px;
            height: 40px;
            border: 4px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: translate(-50%, -50%) rotate(360deg); }
        }

        .cv-header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .cv-header p {
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .cv-body {
            padding: 40px;
        }

        .cv-section {
            margin-bottom: 35px;
            padding: 25px;
            background: rgba(26, 35, 45, 0.5);
            border-radius: 12px;
            border-left: 4px solid var(--theme-primary);
            border: 1px solid rgba(93, 173, 226, 0.2);
        }

        .cv-section h2 {
            color: var(--theme-secondary);
            border-bottom: 2px solid var(--theme-primary);
            padding-bottom: 12px;
            margin-bottom: 20px;
            font-size: 1.6rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cv-item {
            margin-bottom: 20px;
            padding: 15px;
            background: var(--bg);
            border-radius: 8px;
            border-left: 3px solid var(--theme-secondary);
        }

        .cv-item h3 {
            margin: 0 0 8px 0;
            font-size: 1.2rem;
            color: var(--text);
        }

        .cv-item .company {
            color: var(--accent);
            font-weight: 600;
        }

        .cv-item .date {
            color: #94a3b8;
            font-size: 0.9rem;
            font-style: italic;
            margin-bottom: 8px;
        }

        .cv-item p {
            line-height: 1.6;
            color: #cbd5e1;
        }

        .skill-item {
            margin-bottom: 20px;
        }

        .skill-name {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .skill-bar {
            background: var(--bg);
            height: 12px;
            border-radius: 6px;
            overflow: hidden;
            border: 1px solid rgba(93, 173, 226, 0.3);
        }

        .skill-progress {
            background: linear-gradient(90deg, var(--theme-primary), var(--theme-secondary));
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 8px;
            color: white;
            font-size: 0.75rem;
            font-weight: 600;
            transition: width 1s ease;
        }

        .social-links {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .social-link {
            padding: 10px 20px;
            background: rgba(74, 144, 226, 0.2);
            border-radius: 8px;
            text-decoration: none;
            color: var(--accent);
            font-weight: 600;
            transition: all 0.3s ease;
            border: 1px solid var(--accent);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .social-link:hover {
            background: var(--theme-primary);
            color: white;
            transform: translateY(-2px);
        }

        .actions {
            padding: 25px 40px;
            background: rgba(26, 35, 45, 0.8);
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            border-top: 1px solid rgba(93, 173, 226, 0.2);
        }

        .btn {
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--accent);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: var(--secondary);
            color: white;
        }

        .btn-secondary:hover {
            background: #34495e;
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .cv-container {
                border-radius: 12px;
            }

            .cv-header {
                padding: 30px 20px;
            }

            .cv-header h1 {
                font-size: 1.8rem;
            }

            .cv-header p {
                font-size: 0.95rem;
            }

            .cv-photo,
            .cv-avatar-placeholder {
                width: 120px;
                height: 120px;
                font-size: 3rem;
            }

            .cv-body {
                padding: 25px 20px;
            }

            .cv-section {
                padding: 20px;
                margin-bottom: 25px;
            }

            .cv-section h2 {
                font-size: 1.3rem;
            }

            .cv-item {
                padding: 12px;
            }

            .cv-item h3 {
                font-size: 1.1rem;
            }

            .actions {
                padding: 20px;
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .social-links {
                gap: 10px;
            }

            .social-link {
                flex: 1 1 calc(50% - 5px);
                justify-content: center;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .cv-header {
                padding: 25px 15px;
            }

            .cv-header h1 {
                font-size: 1.5rem;
            }

            .cv-header p {
                font-size: 0.85rem;
            }

            .cv-photo,
            .cv-avatar-placeholder {
                width: 100px;
                height: 100px;
                font-size: 2.5rem;
                border: 3px solid white;
            }

            .cv-body {
                padding: 20px 15px;
            }

            .cv-section {
                padding: 15px;
                margin-bottom: 20px;
            }

            .cv-section h2 {
                font-size: 1.2rem;
                padding-bottom: 10px;
            }

            .cv-item {
                padding: 10px;
            }

            .cv-item h3 {
                font-size: 1rem;
            }

            .cv-item .company,
            .cv-item .date {
                font-size: 0.85rem;
            }

            .skill-item {
                margin-bottom: 15px;
            }

            .skill-name {
                font-size: 14px;
            }

            .skill-bar {
                height: 10px;
            }

            .skill-progress {
                font-size: 0.7rem;
                padding-right: 5px;
            }

            .social-link {
                flex: 1 1 100%;
                font-size: 13px;
                padding: 8px 15px;
            }

            .actions {
                padding: 15px;
            }

            .btn {
                padding: 10px 20px;
                font-size: 14px;
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            .cv-container {
                max-width: 750px;
            }
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            .actions {
                display: none;
            }
            .cv-container {
                box-shadow: none;
                border: none;
                max-width: 100%;
            }
            .cv-section {
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="cv-container" data-theme="{{ $cv->theme }}">
        <div class="cv-header">
            @if($cv->photo)
                <img
                    src="{{ Storage::url($cv->photo) }}"
                    alt="Photo de {{ $cv->full_name }}"
                    class="cv-photo"
                    loading="lazy"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                >
                <div class="cv-avatar-placeholder" style="display: none;">
                    {{ strtoupper(substr($cv->first_name, 0, 1) . substr($cv->last_name, 0, 1)) }}
                </div>
            @else
                <div class="cv-avatar-placeholder">
                    {{ strtoupper(substr($cv->first_name, 0, 1) . substr($cv->last_name, 0, 1)) }}
                </div>
            @endif
            <h1>{{ $cv->full_name }}</h1>
            <p>{{ $cv->email }} @if($cv->phone) | {{ $cv->phone }} @endif</p>
            @if($cv->address)
                <p style="margin-top: 8px;">📍 {{ $cv->address }}</p>
            @endif
        </div>

        <div class="cv-body">
            @if($cv->about)
                <div class="cv-section">
                    <h2>📝 À propos</h2>
                    <p style="line-height: 1.8; color: #cbd5e1;">{{ $cv->about }}</p>
                </div>
            @endif

            @if($cv->experiences->count())
                <div class="cv-section">
                    <h2>💼 Expériences professionnelles</h2>
                    @foreach($cv->experiences as $exp)
                        <div class="cv-item">
                            <h3>{{ $exp->position }}</h3>
                            <p class="company">{{ $exp->company }}</p>
                            <p class="date">
                                {{ $exp->start_date->format('m/Y') }} -
                                {{ $exp->current ? 'Présent' : $exp->end_date->format('m/Y') }}
                            </p>
                            @if($exp->description)
                                <p>{{ $exp->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            @if($cv->education->count())
                <div class="cv-section">
                    <h2>🎓 Formation</h2>
                    @foreach($cv->education as $edu)
                        <div class="cv-item">
                            <h3>{{ $edu->degree }}</h3>
                            <p class="company">{{ $edu->school }}</p>
                            @if($edu->field)
                                <p style="color: var(--accent); margin-bottom: 5px;">{{ $edu->field }}</p>
                            @endif
                            <p class="date">
                                {{ $edu->start_date->format('Y') }} -
                                {{ $edu->current ? 'En cours' : $edu->end_date->format('Y') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($cv->skills->count())
                <div class="cv-section">
                    <h2>⚡ Compétences</h2>
                    @foreach($cv->skills as $skill)
                        <div class="skill-item">
                            <div class="skill-name">
                                <span>{{ $skill->name }}</span>
                                @if($skill->category)
                                    <span style="color: #94a3b8; font-size: 0.9rem;">{{ $skill->category }}</span>
                                @endif
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: {{ $skill->level }}%;">
                                    {{ $skill->level }}%
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($cv->socialLinks->count())
                <div class="cv-section">
                    <h2>🔗 Liens</h2>
                    <div class="social-links">
                        @foreach($cv->socialLinks as $link)
                            <a href="{{ $link->url }}" target="_blank" class="social-link">
                                @if($link->platform == 'linkedin') 💼
                                @elseif($link->platform == 'github') 🐙
                                @elseif($link->platform == 'twitter') 🐦
                                @else 🌐
                                @endif
                                {{ ucfirst($link->platform) }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="actions">
            <a href="{{ route('cv.index') }}" class="btn btn-secondary">← Retour</a>
            <a href="{{ route('cv.edit', $cv) }}" class="btn btn-primary">✏️ Modifier</a>
            <a href="{{ route('cv.pdf', $cv) }}" class="btn btn-success">📥 Télécharger PDF</a>
        </div>
    </div>

    <script>
        // Animation des barres de compétences au chargement
        window.addEventListener('load', function() {
            document.querySelectorAll('.skill-progress').forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
            });
        });
    </script>
</body>
</html>
