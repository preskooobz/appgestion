{{-- filepath: c:\xampp\htdocs\appGestion\resources\views\cv\index.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes CVs - CV Builder Pro</title>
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
            padding: 20px;
            color: var(--text);
        }

        .header {
            max-width: 1400px;
            margin: 0 auto 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            padding: 30px;
            background: var(--bg-light);
            border-radius: 20px;
            border: 1px solid rgba(93, 173, 226, 0.2);
        }

        .header h1 {
            color: var(--text);
            font-size: 2.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 15px rgba(74, 144, 226, 0.3);
        }

        .btn-primary:hover {
            background: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(74, 144, 226, 0.4);
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.2);
            color: var(--danger);
            border: 2px solid var(--danger);
        }

        .btn-logout:hover {
            background: var(--danger);
            color: white;
        }

        .alert {
            max-width: 1400px;
            margin: 0 auto 30px;
            padding: 16px 24px;
            border-radius: 12px;
            background: var(--bg-light);
            color: var(--success);
            border: 1px solid var(--success);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.2);
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .cv-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }

        .cv-card {
            background: var(--bg-light);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(93, 173, 226, 0.2);
        }

        .cv-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }

        .cv-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(74, 144, 226, 0.3);
            border-color: var(--accent);
        }

        .cv-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .cv-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(74, 144, 226, 0.4);
        }

        .cv-info h3 {
            font-size: 1.4rem;
            color: var(--text);
            margin-bottom: 5px;
        }

        .cv-email {
            color: var(--accent);
            font-size: 14px;
        }

        .cv-details {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 25px;
        }

        .cv-detail {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #94a3b8;
            font-size: 14px;
        }

        .cv-detail-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(74, 144, 226, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .theme-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 8px;
            background: rgba(74, 144, 226, 0.2);
            color: var(--accent);
            font-size: 13px;
            font-weight: 600;
            border: 1px solid var(--accent);
        }

        .cv-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .cv-actions .btn {
            justify-content: center;
            padding: 10px 16px;
            font-size: 14px;
        }

        .btn-view {
            background: var(--primary);
            color: white;
        }

        .btn-view:hover {
            background: var(--accent);
        }

        .btn-edit {
            background: var(--secondary);
            color: white;
        }

        .btn-edit:hover {
            background: #34495e;
        }

        .btn-pdf {
            background: var(--success);
            color: white;
        }

        .btn-pdf:hover {
            background: #059669;
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.2);
            color: var(--danger);
            border: 1px solid var(--danger);
            grid-column: 1 / -1;
        }

        .btn-delete:hover {
            background: var(--danger);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 80px 20px;
            background: var(--bg-light);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            border: 1px solid rgba(93, 173, 226, 0.2);
        }

        .empty-state-icon {
            font-size: 80px;
            margin-bottom: 20px;
        }

        .empty-state h2 {
            color: var(--text);
            font-size: 2rem;
            margin-bottom: 15px;
        }

        .empty-state p {
            color: #94a3b8;
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        @media (max-width: 768px) {
            .header {
                padding: 20px;
            }

            .header h1 {
                font-size: 1.8rem;
            }

            .header-actions {
                flex-direction: column;
                width: 100%;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .cv-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .cv-card {
                padding: 20px;
            }

            .cv-actions {
                grid-template-columns: 1fr;
            }

            .cv-actions .btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }

            .header {
                padding: 15px;
            }

            .header h1 {
                font-size: 1.5rem;
            }

            .cv-card {
                padding: 15px;
            }

            .cv-avatar {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }

            .cv-info h3 {
                font-size: 1.1rem;
            }

            .cv-email {
                font-size: 12px;
            }

            .empty-state {
                padding: 40px 15px;
            }

            .empty-state h2 {
                font-size: 1.5rem;
            }

            .empty-state-icon {
                font-size: 60px;
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            .cv-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1025px) and (max-width: 1440px) {
            .cv-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><span>📄</span> Mes CVs</h1>
        <div class="header-actions">
            <a href="{{ route('cv.create') }}" class="btn btn-primary">
                <span>✨</span> Créer un nouveau CV
            </a>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-logout">
                    <span>🚪</span> Déconnexion
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert">
            <span style="font-size: 24px;">✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="container">
        @forelse($cvs as $cv)
            @if($loop->first)
                <div class="cv-grid">
            @endif

            <div class="cv-card">
                <div class="cv-header">
                    <div class="cv-avatar">
                        {{ strtoupper(substr($cv->first_name, 0, 1) . substr($cv->last_name, 0, 1)) }}
                    </div>
                    <div class="cv-info">
                        <h3>{{ $cv->full_name }}</h3>
                        <div class="cv-email">{{ $cv->email }}</div>
                    </div>
                </div>

                <div class="cv-details">
                    @if($cv->phone)
                        <div class="cv-detail">
                            <div class="cv-detail-icon">📱</div>
                            <span>{{ $cv->phone }}</span>
                        </div>
                    @endif

                    <div class="cv-detail">
                        <div class="cv-detail-icon">🎨</div>
                        <span class="theme-badge">{{ ucfirst($cv->theme) }}</span>
                    </div>

                    <div class="cv-detail">
                        <div class="cv-detail-icon">📅</div>
                        <span>Créé le {{ $cv->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>

                <div class="cv-actions">
                    <a href="{{ route('cv.show', $cv) }}" class="btn btn-view">
                        👁️ Voir
                    </a>
                    <a href="{{ route('cv.edit', $cv) }}" class="btn btn-edit">
                        ✏️ Modifier
                    </a>
                    <a href="{{ route('cv.pdf', $cv) }}" class="btn btn-pdf">
                        📥 PDF
                    </a>
                    <form action="{{ route('cv.destroy', $cv) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce CV ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-delete">
                            🗑️ Supprimer
                        </button>
                    </form>
                </div>
            </div>

            @if($loop->last)
                </div>
            @endif
        @empty
            <div class="empty-state">
                <div class="empty-state-icon">📝</div>
                <h2>Aucun CV pour le moment</h2>
                <p>Commencez par créer votre premier CV professionnel</p>
                <a href="{{ route('cv.create') }}" class="btn btn-primary" style="font-size: 18px; padding: 16px 32px;">
                    <span>✨</span> Créer mon premier CV
                </a>
            </div>
        @endforelse
    </div>
</body>
</html>
