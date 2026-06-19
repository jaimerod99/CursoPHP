<?php
session_start();
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/dao/GimnasioDAO.php';
require_once __DIR__ . '/dao/ClaseDAO.php';

$gymDao = new GimnasioDAO();
$claseDao = new ClaseDAO();

$gyms = $gymDao->leerTodos();

$ordenar = $_GET['ordenar'] ?? null; // ASC/DESC por nombre
$idGimnasio = !empty($_GET['idGimnasio']) ? (int)$_GET['idGimnasio'] : null;
$dia = !empty($_GET['dia']) ? (int)$_GET['dia'] : null;

/* $clases = $claseDao->leerTodos($ordenar, $idGimnasio, $dia); */
$page = !empty($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 2;
$result = $claseDao->leerPaginado($page, $perPage, $ordenar, $idGimnasio, $dia);

$clases = $result['rows'];
$totalPages = $result['pages'];
$totalClasesVisibles = $result['total'];
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <title>Cadena Gym · Inicio</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <?php require_once __DIR__ . '/inc/header.php'; ?>
  <main>


    <section class="landing">
      <div class="landing__hero">
        <div class="hero__copy">
          <div class="chip">🔥 Promo · 3 sedes · Clases dirigidas</div>
          <h1 class="hero__title">Entrena en <span>Cadena Gym</span></h1>
          <p class="hero__subtitle">
            Fitness, fuerza, cardio y clases. Consulta horarios en segundos y apúntate desde tu zona de socio.
          </p>

          <div class="hero__cta">
            <a class="cta cta--primary" href="views/auth/register.php">🚀 Hazte socio</a>
            <a class="cta cta--ghost" href="views/auth/login.php">🔐 Login socio</a>
          </div>

          <div class="hero__metrics">
            <div class="metric">
              <div class="metric__num"><?= count($gyms) ?></div>
              <div class="metric__label">Gimnasios</div>
            </div>
            <div class="metric">
              <div class="metric__num"><?= (int)$totalClasesVisibles ?></div>

              <div class="metric__label">Clases visibles</div>
            </div>
            <div class="metric">
              <div class="metric__num">+100%</div>
              <div class="metric__label">Motivación</div>
            </div>
          </div>

          <div class="hero__cards">
            <div class="card-mini">
              <div class="card-mini__icon">💪</div>
              <div>
                <div class="card-mini__title">Sala fitness</div>
                <div class="card-mini__text">Máquinas + peso libre</div>
              </div>
            </div>
            <div class="card-mini">
              <div class="card-mini__icon">🧘</div>
              <div>
                <div class="card-mini__title">Clases</div>
                <div class="card-mini__text">Pilates, Spinning, HIIT</div>
              </div>
            </div>
            <div class="card-mini">
              <div class="card-mini__icon">📍</div>
              <div>
                <div class="card-mini__title">3 sedes</div>
                <div class="card-mini__text">Madrid · Valencia · Bilbao</div>
              </div>
            </div>
          </div>
        </div>

        
        <div class="hero__media">
          <div class="video-container"> 
            <div class="video-shell">
              <video class="promo-video" autoplay muted loop playsinline
                poster="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1600&q=60">
                <source src="https://cdn.coverr.co/videos/coverr-a-young-man-training-at-the-gym-1607/1080p.mp4" type="video/mp4">
              </video>
              <div class="video-glass">
                <div class="video-glass__title">Tu mejor versión empieza hoy</div>
                <div class="video-glass__text">Horarios claros · Reserva fácil · Ambiente top</div>
              </div>
            </div>
          </div>

          <div class="grid-badges">
            <div class="badge-card"><span>⚡</span> Alta energía</div>
            <div class="badge-card"><span>🧠</span> Entrena con plan</div>
            <div class="badge-card"><span>🕒</span> Horarios simples</div>
            <div class="badge-card"><span>🏋️</span> Material pro</div>
          </div>
        </div>
      </div>
    </section>


    <div class="notice">
      <h1>Bienvenido a Cadena Gym</h1>
      <p>Promoción: 3 gimnasios, clases dirigidas y horarios fáciles de consultar. Regístrate para apuntarte.</p>
    </div>
  <div id="zona-gimnasios"></div>

    <table>
      <thead>
        <tr>
          <th colspan="4">
            <h1>GIMNASIOS</h1>
          </th>
        </tr>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Población</th>
          <th>Ver clases</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($gyms as $g): ?>
          <tr>
            <td class="right"><?= (int)$g['idGimnasio'] ?></td>
            <td><?= h($g['Nombre']) ?></td>
            <td><?= h($g['Poblacion']) ?></td>
            <td>
            <a href="#popup-gym-<?= (int)$g['idGimnasio'] ?>">📅 Horarios</a>

            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php foreach ($gyms as $g): ?>
  <?php $clasesGym = $claseDao->leerPorGimnasio((int)$g['idGimnasio']); ?>

  <div id="popup-gym-<?= (int)$g['idGimnasio'] ?>" class="popup">
    <div class="popup__box">
      <a href="#zona-gimnasios" class="popup__close">✖</a>


      <h2>Horario · <?= h($g['Nombre']) ?> (<?= h($g['Poblacion']) ?>)</h2>

      <?php if (!$clasesGym): ?>
        <p>No hay clases en este gimnasio.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>Clase</th>
              <th>Día</th>
              <th>Inicio</th>
              <th>Fin</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($clasesGym as $c): ?>
              <tr>
                <td><?= h($c['Nombre']) ?></td>
                <td class="right"><?= (int)$c['DiaDelMes'] ?></td>
                <td class="right"><?= h(substr($c['HoraInicio'],0,5)) ?></td>
                <td class="right"><?= h(substr($c['HoraFin'],0,5)) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>

    <!--  VIDEO TOUR  -->
    <section class="video-tour">
      <div class="video-tour__grid">
        <div class="video-tour__copy">
          <div class="chip">🎥 Tour · Instalaciones reales</div>

          <h2 class="video-tour__title">Mira el ambiente antes de venir</h2>

          <p class="video-tour__text">
            Descubre nuestras salas, material y clases. Tres sedes, misma energía.
            Si te gusta lo que ves, regístrate y apúntate a tu primera clase.
          </p>

          <div class="video-tour__divider"></div>


        </div>

        <div class="video-tour__media">
          <div class="video-tour__frame">
            <video class="video-tour__video" autoplay muted loop playsinline preload="metadata"
              poster="../media/video/poster2.jpg">
              <source src="./media/video/GimnasioVideo.mp4" type="video/mp4">
              <source src="./media/video/GimnasioVideo.webm" type="video/webm">
              Tu navegador no soporta video HTML5.
            </video>



            <div class="video-tour__glass">
              <div class="video-tour__glassTitle">Tour rápido </div>
              <div class="video-tour__glassText">Instalaciones + vibe + clases</div>
            </div>
          </div>
        </div>
      </div>
    </section>


    <table id="busqueda">
      <thead>
        <tr>
          <th colspan="7">
            <h1>HORARIOS / CLASES</h1>
          </th>
        </tr>
        <tr>
          <th colspan="7" class="left">
            <form method="get" action="index.php#busqueda">
              <input type="submit" value="🔎 Filtrar" name="btnbuscar">
              <a href="index.php#busqueda">🔄 Limpiar</a>
              <select name="idGimnasio">
                <option value="">Todos los gimnasios</option>
                <?php foreach ($gyms as $g): ?>
                  <option value="<?= (int)$g['idGimnasio'] ?>" <?= ($idGimnasio == (int)$g['idGimnasio']) ? 'selected' : '' ?>>
                    <?= h($g['Nombre']) ?> (<?= h($g['Poblacion']) ?>)
                  </option>
                <?php endforeach; ?>
              </select>
              <input type="number" name="dia" min="1" max="31" placeholder="Día (1-31)" value="<?= h((string)($dia ?? '')) ?>">
              <a href="index.php?<?= http_build_query(array_filter(['idGimnasio' => $idGimnasio, 'dia' => $dia, 'ordenar' => 'ASC'])) ?>#busqueda">↑ Ord ASC</a>
              <a href="index.php?<?= http_build_query(array_filter(['idGimnasio' => $idGimnasio, 'dia' => $dia, 'ordenar' => 'DESC'])) ?>#busqueda">↓ Ord DESC</a>

            </form>
          </th>
        </tr>
        <tr>
          <th>ID</th>
          <th>Clase</th>
          <th>Día</th>
          <th>Inicio</th>
          <th>Fin</th>
          <th>Gimnasio</th>
          <th>Cupo</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($clases as $c): ?>
          <tr>
            <td class="right"><?= (int)$c['idClase'] ?></td>
            <td><?= h($c['Nombre']) ?></td>
            <td class="right"><?= (int)$c['DiaDelMes'] ?></td>
            <td class="right"><?= h(substr($c['HoraInicio'], 0, 5)) ?></td>
            <td class="right"><?= h(substr($c['HoraFin'], 0, 5)) ?></td>
            <td><?= h($c['nombreGimnasio']) ?> <span class="badge"><?= h($c['Poblacion']) ?></span></td>
            <td class="right"><?= (int)$c['CupoDisponible'] ?> / <?= (int)$c['CupoMax'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="pager">
      <?php
    
      $qs = $_GET;
      for ($p = 1; $p <= $totalPages; $p++):
        $qs['page'] = $p;
        $url = 'index.php?' . http_build_query($qs) . '#busqueda';

      ?>
        <a class="<?= ($p == $page) ? 'active' : '' ?>" href="<?= h($url) ?>"><?= $p ?></a>
      <?php endfor; ?>
    </div>


  </main>
  <?php require_once __DIR__ . '/inc/footer.php'; ?>
</body>

</html>