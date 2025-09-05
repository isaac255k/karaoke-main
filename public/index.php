<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <title>Karaoke Framework</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
      body {
        background: linear-gradient(135deg, #e8f5e9 0%, #a5d6a7 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Arial, sans-serif;
      }
      .navbar-custom {
        background: linear-gradient(90deg, #388e3c 60%, #66bb6a 100%);
        border-radius: 0 0 18px 18px;
        box-shadow: 0 4px 16px rgba(56,142,60,0.10);
        margin-bottom: 32px;
      }
      .navbar-custom ul {
        display: flex;
        justify-content: center;
        gap: 2rem;
        padding: 18px 0;
        margin: 0;
        list-style: none;
      }
      .navbar-custom li a {
        color: #fff;
        font-weight: 600;
        font-size: 1.15rem;
        text-decoration: none;
        padding: 8px 18px;
        border-radius: 18px;
        transition: background 0.2s, color 0.2s;
      }
      .navbar-custom li a:hover {
        background: #c8e6c9;
        color: #388e3c;
      }
      .container-main {
        background: rgba(255,255,255,0.97);
        border-radius: 24px;
        box-shadow: 0 8px 32px 0 rgba(56,142,60,0.10);
        padding: 40px 30px 30px 30px;
        max-width: 1100px;
        margin: 0 auto;
      }
      h2 {
        font-weight: 700;
        color: #388e3c;
        letter-spacing: 1px;
        text-align: center;
        margin-bottom: 32px;
        text-shadow: 0 2px 8px rgba(56,142,60,0.08);
      }
      .genre-card-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 32px;
        min-height: 260px;
        margin-bottom: 10px;
        position: relative;
        overflow: hidden;
      }
      .genre-circle {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        overflow: hidden;
        position: relative;
        box-shadow: 0 4px 16px rgba(56,142,60,0.18);
        transition: transform 0.3s, box-shadow 0.3s;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, #c8e6c9 60%, #a5d6a7 100%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        text-align: center;
      }
      .genre-circle:hover {
        transform: scale(1.08) rotate(-2deg);
        box-shadow: 0 8px 32px rgba(56,142,60,0.22);
        z-index: 2;
      }
      .genre-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #fff;
        box-shadow: 0 2px 8px rgba(56,142,60,0.10);
        margin-top: 18px;
        transition: filter 0.2s;
      }
      .genre-circle:hover .genre-image {
        filter: brightness(0.85) blur(1px);
      }
      .genre-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 40%;
        background: linear-gradient(0deg, #388e3ccc 80%, transparent 100%);
        display: flex;
        align-items: flex-end;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.2s;
        border-radius: 0 0 50% 50%;
        padding-bottom: 18px;
      }
      .genre-circle:hover .genre-overlay {
        opacity: 1;
      }
      .genre-link {
        color: #fff;
        font-weight: 700;
        font-size: 1.15rem;
        text-decoration: none;
        letter-spacing: 0.5px;
        text-shadow: 0 2px 8px rgba(56,142,60,0.18);
        transition: color 0.2s;
        display: block;
        width: 100%;
        text-align: center;
        margin-top: 8px;
      }
      .genre-link:hover {
        color: #c8e6c9;
      }
      .genre-tooltip {
        visibility: hidden;
        opacity: 0;
        width: 180px;
        background: #fff;
        color: #388e3c;
        text-align: center;
        border-radius: 10px;
        padding: 10px 12px;
        position: absolute;
        z-index: 10;
        bottom: 110%;
        left: 50%;
        transform: translateX(-50%);
        box-shadow: 0 4px 16px 0 rgba(56,142,60,0.10);
        font-size: 0.98rem;
        pointer-events: none;
        transition: opacity 0.3s;
      }
      .genre-circle:hover .genre-tooltip {
        visibility: visible;
        opacity: 1;
      }
      .genre-tooltip::after {
        content: '';
        position: absolute;
        top: 100%;
        left: 50%;
        margin-left: -8px;
        border-width: 8px;
        border-style: solid;
        border-color: #fff transparent transparent transparent;
      }
      @media (max-width: 700px) {
        .container-main {
          padding: 18px 4px 18px 4px;
        }
        .genre-card-container {
          gap: 18px;
        }
        .genre-circle {
          width: 100px;
          height: 100px;
        }
        .genre-image {
          width: 56px;
          height: 56px;
        }
        .genre-tooltip {
          width: 120px;
          font-size: 0.85rem;
        }
      }
    </style>
  </head>
  <body>
    <nav class="navbar-custom">
      <ul>
        <li><a href="/home"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="/genero"><i class="fas fa-theater-masks"></i> Gêneros</a></li>
        <li><a href="/musica"><i class="fas fa-music"></i> Músicas</a></li>
        <li><a href="/vinculo"><i class="fas fa-link"></i> Vínculos</a></li>
        <li><a href="/usuario"><i class="fas fa-user"></i> Usuário</a></li>
      </ul>
    </nav>
    <div class="container-main">
      <h2>Bem-vindo ao Karaoke!</h2>
      <div id="genreContainer" class="genre-card-container">
        <?php
        // Exemplo de gêneros e descrições. Substitua pelo seu array real.
        $generos = [
          ['id' => 1, 'nome' => 'Pop', 'imagem' => '/assets/img/pop.jpg'],
          ['id' => 2, 'nome' => 'Rock', 'imagem' => '/assets/img/rock.jpg'],
          ['id' => 3, 'nome' => 'Sertanejo', 'imagem' => '/assets/img/sertanejo.jpg'],
          ['id' => 4, 'nome' => 'Pagode', 'imagem' => '/assets/img/pagode.jpg'],
          ['id' => 5, 'nome' => 'Funk', 'imagem' => '/assets/img/funk.jpg'],
          ['id' => 6, 'nome' => 'Axé', 'imagem' => '/assets/img/axe.jpg'],
          ['id' => 7, 'nome' => 'Forró', 'imagem' => '/assets/img/forro.jpg'],
          ['id' => 8, 'nome' => 'MPB', 'imagem' => '/assets/img/mpb.jpg'],
          ['id' => 9, 'nome' => 'Samba', 'imagem' => '/assets/img/samba.jpg'],
          ['id' => 10, 'nome' => 'Internacional', 'imagem' => '/assets/img/internacional.jpg'],
        ];
        $descriptions = [
          'Pop' => 'Hits atuais e clássicos que todo mundo conhece.',
          'Rock' => 'Guitarras marcantes e energia das grandes bandas.',
          'Sertanejo' => 'O melhor da música sertaneja, modão e universitário.',
          'Pagode' => 'Samba romântico, descontraído e animado.',
          'Funk' => 'Batidas envolventes e letras marcantes do funk brasileiro.',
          'Axé' => 'Ritmos baianos, carnaval e muita animação.',
          'Forró' => 'Arrasta-pé, xote, baião e tradição nordestina.',
          'MPB' => 'Música Popular Brasileira: poesia e diversidade sonora.',
          'Samba' => 'Raiz, enredo e muito suingue brasileiro.',
          'Internacional' => 'Sucessos mundiais de todos os estilos.',
        ];
        foreach ($generos as $genero) {
          $desc = isset($descriptions[$genero['nome']]) ? $descriptions[$genero['nome']] : 'Descubra grandes sucessos deste estilo!';
        ?>
          <div class="genre-circle genre-card" style="display:block;">
            <span class="genre-tooltip"><?= $desc ?></span>
            <img src="<?= $genero['imagem'] ?>" alt="<?= $genero['nome'] ?>" class="genre-image">
            <div class="genre-overlay">
              <a href="/home/genero/<?= $genero['id'] ?>" class="genre-link"><?= $genero['nome'] ?></a>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
    <?php
      require '../Application/autoload.php';
      use Application\core\App;
      use Application\core\Controller;
      $app = new App();
    ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/assets/js/jquery.slim.min.js"></script>
    <script src="/assets/js/bootstrap.min.js"></script>
  </body>
</html>
