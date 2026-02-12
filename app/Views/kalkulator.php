<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Kalkulator</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="<?= base_url('assets/img/c81a92722c1e4c4bc4a538e8a4cfc427.jpg')?>" rel="icon">
  <link href="<?= base_url('assets/img/apple-touch-icon.png')?>" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/boxicons/css/boxicons.min.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/quill/quill.snow.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/quill/quill.bubble.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/remixicon/remixicon.css')?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/simple-datatables/style.css')?>" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="<?= base_url('assets/css/style.css')?>" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Updated: Sep 18 2023 with Bootstrap v5.3.2
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="<?=base_url('/')?>" class="logo d-flex align-items-center">
        <span class="d-none d-lg-block">Kalkulator</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->
      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link" href="<?=base_url('/')?>">
          <i class="bi bi-grid"></i>
          <span>Kalkulator</span>
        </a>
      </li><!-- End Dashboard Nav -->
</ul>

  </aside><!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Kalkulator</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="<?=base_url('/')?>">Home</a></li>
          <li class="breadcrumb-item active">Kalkulator</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    <section class="section">
      <div class="row">
        <div class="col-lg-6">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Kalkulator</h5>
<div id="historyArea" class="mb-3"></div>

              <!-- Horizontal Form -->
              <form onsubmit="return false;">
  <div class="row mb-3">
    <label class="col-sm-2 col-form-label">Angka 1</label>
    <div class="col-sm-10">
      <!-- <input type="number" class="form-control" id="angka1"> -->
       <input type="number" class="form-control" id="angka1" oninput="autoHitung()">
    </div>
  </div>

  <div class="row mb-3">
    <label class="col-sm-2 col-form-label">Angka 2</label>
    <div class="col-sm-10">
      <!-- <input type="number" class="form-control" id="angka2"> -->
       <input type="number" class="form-control" id="angka2" oninput="autoHitung()">

    </div>
  </div>

  <!-- <div class="text-center mb-3">
    <button type="button" class="btn btn-primary" onclick="hitung('+')">+</button>
    <button type="button" class="btn btn-primary" onclick="hitung('-')">−</button>
    <button type="button" class="btn btn-primary" onclick="hitung('*')">×</button>
    <button type="button" class="btn btn-primary" onclick="hitung('/')">÷</button>
  </div> -->
<div id="resultArea" class="mt-3">
  <div class="alert alert-primary py-2 mb-2">Hasil (+) = <span id="resPlus">-</span></div>
  <div class="alert alert-primary py-2 mb-2">Hasil (−) = <span id="resMinus">-</span></div>
  <div class="alert alert-primary py-2 mb-2">Hasil (×) = <span id="resKali">-</span></div>
  <!-- <div class="alert alert-primary py-2 mb-0">(÷) <span id="resBagi">-</span></div> -->
   <div class="alert py-2 mb-0" id="alertBagi">
  Hasil (÷) = <span id="resBagi">-</span>
</div>

</div>
<!-- 
  <div class="row mb-3">
    <label class="col-sm-2 col-form-label">Hasil</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="hasil" readonly>
    </div>
  </div> -->
<pre></pre>
  <div class="text-center">
    <button type="button" class="btn btn-secondary" onclick="clearForm()">Clear</button>
  </div>
</form>

            </div>
          </div>

        </div>

        </div>
      </div>
    </section>

  </main><!-- End #main -->

  <!-- Vendor JS Files -->
  <script src="<?= base_url('assets/vendor/apexcharts/apexcharts.min.js')?>"></script>
  <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')?>"></script>
  <script src="<?= base_url('assets/vendor/chart.js/chart.umd.js')?>"></script>
  <script src="<?= base_url('assets/vendor/echarts/echarts.min.js')?>"></script>
  <script src="<?= base_url('assets/vendor/quill/quill.min.js')?>"></script>
  <script src="<?= base_url('assets/vendor/simple-datatables/simple-datatables.js')?>"></script>
  <script src="<?= base_url('assets/vendor/tinymce/tinymce.min.js')?>"></script>
  <script src="<?= base_url('assets/vendor/php-email-form/validate.js')?>"></script>

  <!-- Template Main JS File -->
  <script src="<?= base_url('assets/js/main.js')?>"></script>
<!-- 
  <script>
function hitung(operator) {
  const a = parseFloat(document.getElementById('angka1').value);
  const b = parseFloat(document.getElementById('angka2').value);
  const hasilInput = document.getElementById('hasil');
  const historyArea = document.getElementById('historyArea');

  if (isNaN(a) || isNaN(b)) {
    hasilInput.value = 'Isi angka dulu';
    return;
  }

  let result;
  switch (operator) {
    case '+':
      result = a + b;
      break;
    case '-':
      result = a - b;
      break;
    case '*':
      result = a * b;
      break;
    case '/':
      if (b === 0) {
        hasilInput.value = 'Tidak bisa dibagi 0';
        return;
      }
      result = a / b;
      break;
  }

  hasilInput.value = result;

  // bikin history alert
  const historyText = `${a} ${operator} ${b} = ${result}`;

  const alert = document.createElement('div');
alert.className = 'alert alert-success d-flex justify-content-between align-items-center py-2';

alert.innerHTML = `
  <small class="mb-0">${historyText}</small>
  <button type="button" class="btn-close ms-2" aria-label="Close"></button>
`;

alert.querySelector('.btn-close').addEventListener('click', () => {
  alert.remove();
});
  // history terbaru di atas
  historyArea.prepend(alert);

  // batasi maksimal 5 history
  if (historyArea.children.length > 5) {
    historyArea.removeChild(historyArea.lastChild);
  }
}

function clearForm() {
  document.getElementById('angka1').value = '';
  document.getElementById('angka2').value = '';
  document.getElementById('hasil').value = '';
}
</script> -->
<!-- <script>
function autoHitung() {
  const a = parseFloat(document.getElementById('angka1').value);
  const b = parseFloat(document.getElementById('angka2').value);

  const plus  = document.getElementById('resPlus');
  const minus = document.getElementById('resMinus');
  const kali  = document.getElementById('resKali');
  const bagi  = document.getElementById('resBagi');

  if (isNaN(a) || isNaN(b)) {
    plus.textContent  = '-';
    minus.textContent = '-';
    kali.textContent  = '-';
    bagi.textContent  = '-';
    return;
  }

  plus.textContent  = `${a} + ${b} = ${a + b}`;
  minus.textContent = `${a} - ${b} = ${a - b}`;
  kali.textContent  = `${a}( ) ${b} = ${a * b}`;
  bagi.textContent  = b ==(=) 0
    ? `${a} ÷ ${b} = Tidak bisa`
    : `${a} ÷ ${b} = ${a / b}`;
}

function clearForm() {
  document.getElementById('angka1').value = '';
  document.getElementById('angka2').value = '';

  autoHitung();
}
</script> -->
<script>
function autoHitung() {
  const a = parseFloat(document.getElementById('angka1').value);
  const b = parseFloat(document.getElementById('angka2').value);

  const plus  = document.getElementById('resPlus');
  const minus = document.getElementById('resMinus');
  const kali  = document.getElementById('resKali');
  const bagi  = document.getElementById('resBagi');
  const alertBagi = document.getElementById('alertBagi');

  if (isNaN(a) || isNaN(b)) {
    plus.textContent  = '-';
    minus.textContent = '-';
    kali.textContent  = '-';
    bagi.textContent  = '-';

    alertBagi.className = 'alert alert-primary py-2 mb-0';
    return;
  }

  plus.textContent  = `${a} + ${b} = ${a + b}`;
  minus.textContent = `${a} - ${b} = ${a - b}`;
  kali.textContent  = `${a} × ${b} = ${a * b}`;

  // ⚠️ pembagian dengan nol
 // ⚠️ pembagian dengan nol (angka 1 ATAU angka 2)
if (a === 0 || b === 0) {
  bagi.textContent = `${a} ÷ ${b} = Tidak valid (tidak boleh nol)`;
  alertBagi.className = 'alert alert-danger py-2 mb-0';
} else {
  bagi.textContent = `${a} ÷ ${b} = ${a / b}`;
  alertBagi.className = 'alert alert-primary py-2 mb-0';
}

}

function clearForm() {
  document.getElementById('angka1').value = '';
  document.getElementById('angka2').value = '';
  autoHitung();
}
</script>

</body>

</html>