<nav class="navbar navbar-static-top">
      <div class="container">
        <div class="navbar-header">
          <b></b>
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
            <i class="fa fa-bars"></i>
          </button>
        </div>

<?php if ($_SESSION['level']==0) {
  ?>
        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown"><a  href="#" class="dropdown-toggle" data-toggle="dropdown">Profil</a>
			        <ul class="dropdown-menu" role="menu">
                <li><a href="banding.php">Profil</a></li>
                <li><a href="user2.php">Tentang</a></li>
                <li><a href="user3.php">Header</a></li>
                <li><a href="konten.php">Profil Desa</a></li>
                <li><a href="apbd.php">APBD Desa</a></li>
                <li><a href="user5.php">Profil Perangkat Desa</a></li>
                <li><a href="korupsi.php">Profil Desa Anti Korupsi</a></li>
                <li><a href="bayan.php">Master Bayan</a></li>
                <li><a href="dukuh.php">Master Dukuh</a></li>
                <li><a href="penduduk.php">Data Penduduk</a></li>

			        </ul>
            </li>
          </ul>
		    </div>
       
        <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown"><a  href="#" class="dropdown-toggle" data-toggle="dropdown">PPID</a>
			        <ul class="dropdown-menu" role="menu">
                <li><a href="ppid2.php">Konten PPID</a></li>
                <li><a href="ppid.php">PPID</a></li>
			        </ul>
            </li>
          </ul>
		    </div>
        <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown"><a  href="" class="dropdown-toggle" data-toggle="dropdown">Layanan</a>
              <ul class="dropdown-menu" role="menu">
                <li><a href="layanan.php">Layanan</a></li>
                 <li><a href="perpus.php">Perpustakaan</a></li>
                 <li class="divider"></li>
                 <li><a href="v_layanan_administrasi.php">Form Administrasi Masuk</a></li>
                 <li><a href="v_layanan_aduan.php">Form Aduan Masuk</a></li>
                 <li><a href="v_layanan_daring.php">Form Daring Masuk</a></li>
                 <li><a href="v_layanan_survei.php">Hasil Survei Masuk</a></li>
              </ul>
            </li>
          </ul>
        </div>
        <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown"><a  href="" class="dropdown-toggle" data-toggle="dropdown">Inovasi</a>
              <ul class="dropdown-menu" role="menu">
                <li><a href="inovasi.php">Inovasi</a></li>
              </ul>
            </li>
          </ul>
        </div>
        <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown"><a  href="" class="dropdown-toggle" data-toggle="dropdown">Berita</a>
              <ul class="dropdown-menu" role="menu">
                <li><a href="berita.php">Berita</a></li>
              </ul>
            </li>
          </ul>
        </div>
        <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown"><a  href="" class="dropdown-toggle" data-toggle="dropdown">Produk</a>
              <ul class="dropdown-menu" role="menu">
                <li><a href="artikel.php">Produk</a></li>
              </ul>
            </li>
          </ul>
        </div>
        <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown"><a  href="#" class="dropdown-toggle" data-toggle="dropdown">Media</a>
              <ul class="dropdown-menu" role="menu">
                <li><a href="user6.php">Media</a></li>
              </ul>
            </li>
          </ul>
        </div>
        <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown"><a  href="#" class="dropdown-toggle" data-toggle="dropdown">Galeri</a>
              <ul class="dropdown-menu" role="menu">
                <li><a href="user4.php">Foto</a></li>
                <li><a href="user8.php">video</a></li>
              </ul>
            </li>
          </ul>
        </div>
        <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown"><a  href="#" class="dropdown-toggle" data-toggle="dropdown">Aduan</a>
              <ul class="dropdown-menu" role="menu">
                <li><a href="sop.php">SOP Pengaduan Masyarakat</a></li>
                <li><a href="kepala.php">Aduan</a></li>  
              </ul>
            </li>
          </ul>
        </div>
        
        <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown"><a  href="#" class="dropdown-toggle" data-toggle="dropdown">Buku Panduan</a>
              <ul class="dropdown-menu" role="menu">
                <li><a href="tutorial.php">Buku Panduan</a></li>
              </ul>
            </li>
          </ul>
      </div>

     
      <?php } elseif ($_SESSION['level']==1) { ?>
        <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown"><a  href="#" class="dropdown-toggle" data-toggle="dropdown">MASTER</a>
      <ul class="dropdown-menu" role="menu">
            <li><a href="perusahaan.php?jenis=6&kel=<?php echo $_SESSION[kd_skpd];?>">Master Pelanggan Rumah Tempat Tinggal</a></li>
             <li><a href="transaksi2.php">Transaksi</a></li>


      </ul>
           </li>
          </ul>
      </div>

      <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown"><a  href="#" class="dropdown-toggle" data-toggle="dropdown">POTENSI</a>
      <ul class="dropdown-menu" role="menu">
             <li><a href="jumlah_potensi2.php">JUMLAH POTENSI RETRIBUSI</a></li> 

      </ul>
           </li>
          </ul>
      </div>

      <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown"><a  href="#" class="dropdown-toggle" data-toggle="dropdown">TAGIHAN</a>
      <ul class="dropdown-menu" role="menu">
             <li><a href="print_skrd2.php">Cetak SKRD</a></li> 
            <li><a href="transaksi_tahun2.php">Tagihan</a></li>


      </ul>
           </li>
          </ul>
      </div>
  <?php } elseif ($_SESSION['level']==3) { ?>
        <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown"><a  href="#" class="dropdown-toggle" data-toggle="dropdown">LAPORAN</a>
      <ul class="dropdown-menu" role="menu">
            <li><a href="lap_pp_bup.php">Pelaku Perjalanan (PP)</a></li>
             <li><a href="lap_otg_bup.php">Orang Tanpa Gejala (OTG)</a></li>
      <li><a href="lap_odp_bup.php">Orang Dalam Pemantauan (ODP)</a></li>
            <li><a href="lap_pdp_bup.php">Pasien Dalam Pengawasan (PDP)</a></li>
                  <li><a href="lap_covid_bup.php">Positif COVID 19</a></li>

      </ul>
           </li>
          </ul>
      </div>
    <?php }else { ?>

      <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown"><a  href="#" class="dropdown-toggle" data-toggle="dropdown">MASTER</a>
      <ul class="dropdown-menu" role="menu">
            <li><a href="pp.php">Pelaku Perjalanan (PP)</a></li>
		<li><a href="pp2.php">IMPORT EXCEL</a></li>
	    <li><a href="laporan_pp.php">Laporan Pelaku Perjalanan (PP) Excel</a></li>

      </ul>
           </li>
          </ul>
      </div>
     <div class="collapse navbar-collapse pull-left" id="navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="dropdown"><a  href="#" class="dropdown-toggle" data-toggle="dropdown">REKAP PP</a>
      <ul class="dropdown-menu" role="menu">
            <li><a href="lap_pp_kec.php">Rekap Pelaku Perjalanan (PP)</a></li>
	   
      </ul>
           </li>
          </ul>
      </div>
    <?php }?>

        <!-- /.navbar-collapse -->
        <!-- Navbar Right Menu -->
        <div class="navbar-custom-menu">
          <ul class="nav navbar-nav">
            <!-- Messages: style can be found in dropdown.less-->
            <!-- User Account Menu -->
            <li class="dropdown user user-menu">
              <!-- Menu Toggle Button -->
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <!-- The user image in the navbar-->
                <img src="images/tower.png" class="user-image" alt="User Image">
                <!-- hidden-xs hides the username on small devices so only the image appears. -->
                <span class="hidden-xs"><?php echo $_SESSION['username'] ?></span>
              </a>
              <ul class="dropdown-menu">
                <!-- The user image in the menu -->
                <li class="user-header">
                  <img src="images/tower.png" class="img-circle" alt="User Image">

                  <p>
                    <?php echo $_SESSION['username'] ?>
                    <small></small>
                  </p>
                </li>
                <!-- Menu Body -->
                <li class="user-body">
                <!-- Menu Footer-->
                <li class="user-footer">
                  <div class="pull-left">
                    <a href="change-password.php" class="btn btn-default btn-flat">Ubah Password</a>
                  </div>
                  <div class="pull-right">
                    <a href="logout.php" class="btn btn-default btn-flat">Sign out</a>
                  </div>
                </li>
              </ul>
            </li>
          </ul>
        </div>
        <!-- /.navbar-custom-menu -->
      </div>
      <!-- /.container-fluid -->
    </nav>
