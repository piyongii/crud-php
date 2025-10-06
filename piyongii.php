<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Web</title>
    <style>
        /* Reset dan Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f9f9f9;
        }
        
        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        header {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
        }
        
        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid rgba(255, 255, 255, 0.3);
            margin-bottom: 20px;
        }
        
        .name {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .title {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        /* Main Content */
        main {
            padding: 60px 0;
        }
        
        .section {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .section-title {
            color: #2575fc;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        /* Links */
        .links {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
        }
        
        .link-item {
            background: #f0f8ff;
            border-radius: 5px;
            padding: 10px 15px;
            text-decoration: none;
            color: #2575fc;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }
        
        .link-item:hover {
            background: #2575fc;
            color: white;
            transform: translateY(-3px);
        }
        
        .link-icon {
            margin-right: 8px;
        }
        
        /* Footer */
        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 40px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .name {
                font-size: 2rem;
            }
            
            .links {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <?php
        // Data pribadi
        $nama = "Nama Anda";
        $nim = "NH4XXXXXXXX";
        $fakultas = "Fakultas Teknologi Informasi";
        $program_studi = "Teknik Informatika";
        $github_url = "https://github.com/username-masing-masing";
        $github_page_url = "https://username-masing-masing.github.io/";
        
        // Data media sosial
        $social_media = [
            ["name" => "GitHub", "url" => $github_url, "icon" => "github"],
            ["name" => "LinkedIn", "url" => "#", "icon" => "linkedin"],
            ["name" => "Instagram", "url" => "#", "icon" => "instagram"],
            ["name" => "Twitter", "url" => "#", "icon" => "twitter"]
        ];
    ?>
    
    <header>
        <div class="container">
            <img src="foto.jpg" alt="Foto Profil" class="profile-img">
            <h1 class="name"><?php echo $nama; ?></h1>
            <p class="title"><?php echo $nim . " / " . $fakultas . " / " . $program_studi; ?></p>
        </div>
    </header>
    
    <main>
        <div class="container">
            <section class="section">
                <h2 class="section-title">Tentang Saya</h2>
                <p>Halo! Saya <?php echo $nama; ?>, seorang mahasiswa <?php echo $program_studi; ?> di <?php echo $fakultas; ?>. Saya memiliki minat dalam pengembangan web dan teknologi terkini.</p>
                <p>Saat ini saya sedang mempelajari PHP untuk pengembangan sisi server (server-side) dan berbagai teknologi web lainnya.</p>
            </section>
            
            <section class="section">
                <h2 class="section-title">Portofolio & Media Sosial</h2>
                <p>Berikut adalah beberapa tautan ke portofolio dan media sosial saya:</p>
                
                <div class="links">
                    <?php
                        // Menampilkan link GitHub Pages
                        echo '<a href="' . $github_page_url . '" class="link-item" target="_blank">';
                        echo '<span class="link-icon">🌐</span>';
                        echo 'GitHub Pages';
                        echo '</a>';
                        
                        // Menampilkan link media sosial
                        foreach($social_media as $media) {
                            echo '<a href="' . $media['url'] . '" class="link-item" target="_blank">';
                            echo '<span class="link-icon">🔗</span>';
                            echo $media['name'];
                            echo '</a>';
                        }
                    ?>
                </div>
            </section>
            
            <section class="section">
                <h2 class="section-title">Keterampilan</h2>
                <p>Beberapa keterampilan yang saya miliki:</p>
                <ul>
                    <li>Pengembangan Web (HTML, CSS, JavaScript)</li>
                    <li>PHP dan MySQL</li>
                    <li>Git dan GitHub</li>
                    <li>Desain UI/UX Dasar</li>
                </ul>
            </section>
        </div>
    </main>
    
    <footer>
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> <?php echo $nama; ?>. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>