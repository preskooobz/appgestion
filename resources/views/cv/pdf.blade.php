{{-- filepath: c:\xampp\htdocs\appGestion\resources\views\cv\pdf.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>CV - {{ $cv->full_name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #0d6efd;
        }
        .section {
            margin-bottom: 25px;
        }
        .section h2 {
            color: #0d6efd;
            border-bottom: 1px solid #0d6efd;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        .item {
            margin-bottom: 15px;
        }
        .item h3 {
            margin: 0 0 5px 0;
            font-size: 14px;
        }
        .skill-bar {
            background: #e0e0e0;
            height: 15px;
            margin: 5px 0;
        }
        .skill-progress {
            background: #0d6efd;
            height: 100%;
            color: white;
            text-align: center;
            font-size: 10px;
            line-height: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $cv->full_name }}</h1>
        <p>{{ $cv->email }} | {{ $cv->phone }}</p>
        @if($cv->address)
            <p>{{ $cv->address }}</p>
        @endif
    </div>

    @if($cv->about)
        <div class="section">
            <h2>À propos</h2>
            <p>{{ $cv->about }}</p>
        </div>
    @endif

    @if($cv->experiences->count())
        <div class="section">
            <h2>Expériences professionnelles</h2>
            @foreach($cv->experiences as $exp)
                <div class="item">
                    <h3>{{ $exp->position }} - {{ $exp->company }}</h3>
                    <p><em>{{ $exp->start_date->format('m/Y') }} - {{ $exp->current ? 'Présent' : $exp->end_date->format('m/Y') }}</em></p>
                    @if($exp->description)
                        <p>{{ $exp->description }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if($cv->education->count())
        <div class="section">
            <h2>Formation</h2>
            @foreach($cv->education as $edu)
                <div class="item">
                    <h3>{{ $edu->degree }} - {{ $edu->school }}</h3>
                    @if($edu->field)
                        <p>{{ $edu->field }}</p>
                    @endif
                    <p><em>{{ $edu->start_date->format('Y') }} - {{ $edu->current ? 'En cours' : $edu->end_date->format('Y') }}</em></p>
                </div>
            @endforeach
        </div>
    @endif

    @if($cv->skills->count())
        <div class="section">
            <h2>Compétences</h2>
            @foreach($cv->skills as $skill)
                <div class="item">
                    <strong>{{ $skill->name }}</strong>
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
        <div class="section">
            <h2>Liens</h2>
            @foreach($cv->socialLinks as $link)
                <p><strong>{{ ucfirst($link->platform) }}:</strong> {{ $link->url }}</p>
            @endforeach
        </div>
    @endif
</body>
</html>
