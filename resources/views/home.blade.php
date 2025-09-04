<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perkenalan Kelompok</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        h1 {
            text-align: center;
            margin-bottom: 32px;
        }
        .team-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            justify-content: center;
        }
        .member-card {
            background: #e9ecef;
            border-radius: 10px;
            width: 220px;
            padding: 18px;
            text-align: center;
            box-shadow: 0 1px 4px rgba(0,0,0,0.07);
        }
        .member-photo {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 12px;
            border: 3px solid #fff;
            box-shadow: 0 0 6px rgba(0,0,0,0.10);
        }
        .member-name {
            font-size: 1.15em;
            font-weight: bold;
            margin-bottom: 6px;
        }
        .member-desc {
            font-size: 0.98em;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Kelompok 11 PPLG 3</h1>
        <div class="team-grid">
            <div class="member-card">
                <img src="/images/anggota1.jpg" alt="Foto Anggota 1" class="member-photo">
                <div class="member-name">Nama Anggota 1</div>
                <div class="member-desc">Deskripsi singkat anggota 1.</div>
            </div>
            <div class="member-card">
                <img src="/images/anggota2.jpg" alt="Foto Anggota 2" class="member-photo">
                <div class="member-name">Nama Anggota 2</div>
                <div class="member-desc">Deskripsi singkat anggota 2.</div>
            </div>
            <div class="member-card">
                <img src="/images/anggota3.jpg" alt="Foto Anggota 3" class="member-photo">
                <div class="member-name">Nama Anggota 3</div>
                <div class="member-desc">Deskripsi singkat anggota 3.</div>
            </div>
            <div class="member-card">
                <img src="/images/anggota4.jpg" alt="Foto Anggota 4" class="member-photo">
                <div class="member-name">Nama Anggota 4</div>
                <div class="member-desc">Deskripsi singkat anggota 4.</div>
            </div>
            <div class="member-card">
                <img src="/images/anggota5.jpg" alt="Foto Anggota 5" class="member-photo">
                <div class="member-name">Nama Anggota 5</div>
                <div class="member-desc">Deskripsi singkat anggota 5.</div>
            </div>
            <div class="member-card">
                <img src="/images/anggota6.jpg" alt="Foto Anggota 6" class="member-photo">
                <div class="member-name">Nama Anggota 6</div>
                <div class="member-desc">Deskripsi singkat anggota 6.</div>
            </div>
        </div>
    </div>
</body>
</html>