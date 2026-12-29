   <?php $hari_ini = date("Y-m-d"); ?> 

    <!-- Sidebar -->

      <!-- Sidebar user panel (optional) -->
          <!-- Brand Logo -->
   <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
			<?php if(empty($photo)){ ?>
          <img src="dist/img/avatar2.png" class="img-circle elevation-2" alt="User Image">
			<?php }else{ ?>
			<img src="<? echo $profile_url;?>" class="img-circle elevation-2" alt="User Image">
			 <?php } ?>
        </div>
        <div class="info">
			<a href="#" class="d-block"><?php echo ucfirst($session_nama); ?></a>
         <?php echo $session_user->getJobName($session_jobT); ?><br/>
			<a href="?f=login&p=logout">Sign out</a>
        </div>

</div>


      <!-- SidebarSearch Form --> 
  
      <!-- Sidebar Menu -->
       <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          
			          <li class="nav-item">
            <a href="?f=dashboard&p=dashboard&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>&y=<? echo date('Y', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='dashboard'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Home
               
              </p>
            </a>
          </li>

<? if($session_jobT==1 or $session_jobT==18){ ?>

<li class="nav-item <? if($_GET['p']=='tokosparepart'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
				  <a href="#" class="nav-link <? if($_GET['p']=='tokosparepart'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
              Toko Sparepart 
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
				 <ul class="nav nav-treeview">
				<li class="nav-item">
            <a href="?f=tokosparepart&p=tokosparepart&action=toko" class="nav-link <? if($_GET['p']=='tokosparepart' && $_GET['action']=='toko'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Toko</p>
            </a>
          </li>
          	<li class="nav-item">
            <a href="?f=tokosparepart&p=tokosparepart&action=sparepart" class="nav-link <? if($_GET['p']=='tokosparepart' && $_GET['action']=='sparepart'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Sparepart</p>
            </a>
          </li>
				 </ul>
			</li>
			
			<? } ?>
         <li class="nav-header">Menu System</li>
         
         <? if($session_jobT==1){ ?>
         
         <li class="nav-item <? if($_GET['i']=='hino'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link <? if($_GET['i']=='hino'){ ?>active <? }else{ ?>  <? } ?>">
<i class="nav-icon fas fa-circle"></i>
<p>
HINO
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">
<li class="nav-item <? if($_GET['di']=='dhino'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link">
<i class="far fa-circle nav-icon"></i>
<p>
Data Hino
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">
<li class="nav-item">
 <a href="?i=hino&di=dhino&f=pks&p=pks&action=" class="nav-link <? if($_GET['p']=='pks'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>PKS Asal</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hino&di=dhino&f=tongkang&p=tongkang&action=" class="nav-link <? if($_GET['p']=='tongkang'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Tongkang</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hino&di=dhino&f=tujuan&p=tujuan&action=" class="nav-link <? if($_GET['p']=='tujuan'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Tujuan</p>
</a>
</li>
<li class="nav-item">
  <a href="?i=hino&di=dhino&f=kendaraan&p=kendaraan&action=" class="nav-link <? if($_GET['p']=='kendaraan'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Kendaraan</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hino&di=dhino&f=sopir&p=sopir&action=" class="nav-link <? if($_GET['p']=='sopir' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Supir</p>
</a>
</li>
</ul>
</li>


<li class="nav-item">
 <a href="?i=hino&f=importmasterkwitansi&p=import&action=&month=<? echo date("Y-m"); ?>" class="nav-link <? if($_GET['p']=='import'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Import Master Kwitansi</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hino&f=masterkwitansi&p=kwitansi&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansi' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Master Kwitansi</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hino&f=masterkwitansi&p=kwitansi&action=sitb&num=-&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansi' && $_GET['action']=='sitb'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Kwitansi CPO</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hino&f=sopir&p=sopir&action=gajiSopir&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['action']=='gajiSopir' && $_GET['p']=='sopir'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Gaji Sopir</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hino&f=sparepart&p=sparepart&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='sparepart'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Spare Part</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hino&f=pendapatanunit&p=pendapatanunit&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['f']=='pendapatanunit'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Pendapatan Unit</p>
</a>
</li>
</ul>
</li>


        
         <li class="nav-item <? if($_GET['i']=='hdx'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link <? if($_GET['i']=='hdx'){ ?>active <? }else{ ?>  <? } ?>">
<i class="nav-icon fas fa-circle"></i>
<p>
HDX
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">

<li class="nav-item <? if($_GET['di']=='dhdx'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link">
<i class="far fa-circle nav-icon"></i>
<p>
Data HDX
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">
<li class="nav-item">
 <a href="?i=hdx&di=dhdx&f=hdxpks&p=pks&action=" class="nav-link <? if($_GET['p']=='pks'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>PKS Asal</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hdx&di=dhdx&f=hdxtongkang&p=tongkang&action=" class="nav-link <? if($_GET['p']=='tongkang'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Tongkang</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hdx&di=dhdx&f=hdxtujuan&p=tujuan&action=" class="nav-link <? if($_GET['p']=='tujuan'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Tujuan</p>
</a>
</li>
<li class="nav-item">
  <a href="?i=hdx&di=dhdx&f=hdxkendaraan&p=kendaraan&action=" class="nav-link <? if($_GET['p']=='kendaraan'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Kendaraan</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hdx&di=dhdx&f=hdxsopir&p=sopir&action=" class="nav-link <? if($_GET['p']=='sopir' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Supir</p>
</a>
</li>
</ul>
</li>





<li class="nav-item">
 <a href="?i=hdx&f=hdximportmasterkwitansi&p=hdximport&action=&month=<? echo date("Y-m"); ?>" class="nav-link <? if($_GET['p']=='hdximport'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Import Master Kwitansi</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hdx&f=hdxmasterkwitansi&p=kwitansicheck&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansicheck' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Master Kwitansi Check</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hdx&f=hdxmasterkwitansi&p=kwitansi&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansi' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Master Kwitansi</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hdx&f=hdxmasterkwitansi&p=kwitansi&action=sitb&num=-&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansi' && $_GET['action']=='sitb'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Kwitansi CPO</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hdx&f=hdxsopir&p=sopir&action=gajiSopir&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['action']=='gajiSopir' && $_GET['p']=='sopir'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Gaji Sopir</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hdx&f=hdxsparepart&p=sparepart&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='sparepart'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Spare Part</p>
</a>
</li>

<li class="nav-item">
 <a href="?i=hdx&f=hdxpendapatanunit&p=pendapatanunit&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['f']=='hdxpendapatanunit'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Pendapatan Unit</p>
</a>
</li>

</ul>
</li>


 <!-- UNIT LUAR -->   
        
         <li class="nav-item <? if($_GET['i']=='ul'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link <? if($_GET['i']=='ul'){ ?>active <? }else{ ?>  <? } ?>">
<i class="nav-icon fas fa-circle"></i>
<p>
Unit Luar
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">

<li class="nav-item <? if($_GET['di']=='dul'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link">
<i class="far fa-circle nav-icon"></i>
<p>
Data Unit Luar
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">

<li class="nav-item">
  <a href="?i=ul&di=dul&f=kendaraanul&p=kendaraanul&action=" class="nav-link <? if($_GET['p']=='kendaraanul'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Kendaraan</p>
</a>
</li>

</ul>
</li>

<li class="nav-item">
 <a href="?i=ul&f=importmasterkwitansiul&p=importul&action=&month=<? echo date("Y-m"); ?>" class="nav-link <? if($_GET['p']=='importul'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Import Master Kwitansi</p>
</a>
</li>

<li class="nav-item">
 <a href="?i=ul&f=masterkwitansiul&p=kwitansiul&action=&shift=A&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansiul' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Master Kwitansi Unit Luar</p>
</a>
</li>

<li class="nav-item">
<a href="?i=ul&f=masterkwitansiul&p=kwitansiul&action=sitb&shift=A&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansiul' && $_GET['action']=='sitb'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Kwitansi CPO</p>
</a>
</li>

<li class="nav-item">
 <a href="?i=ul&f=pendapatanunitul&p=pendapatanunitul&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['f']=='pendapatanunitul'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Pendapatan Unit</p>
</a>
</li>

</ul>
</li>

 <!-- DANA OPERASIONAL -->  
        
<li class="nav-item <? if($_GET['f']=='danaoperasional'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link <? if($_GET['f']=='danaoperasional'){ ?>active <? }else{ ?>  <? } ?>">
<i class="nav-icon fas fa-circle"></i>
<p>
Dana Operasional
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">
<li class="nav-item">
 <a href="?f=danaoperasional&p=brankas&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='brankas'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Brankas</p>
</a>
</li>
<li class="nav-item">
 <a href="?f=danaoperasional&p=danaoperasional&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='danaoperasional'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Dana Operasional</p>
</a>
</li>
<li class="nav-item">
 <a href="?f=danaoperasional&p=transaksidanaoperasional&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='transaksidanaoperasional'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Transaksi Operasional</p>
</a>
</li>
<li class="nav-item">
 <a href="?f=laporankeuangan&p=laporankeuangan&action=&num=Semua&y=<? echo date('Y', strtotime($hari_ini)); ?>&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='transaksidanaoperasional'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Laporan Keuangan</p>
</a>
</li>
<li class="nav-item">
 <a href="?f=danaoperasional&p=transaksidanalapangan&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='transaksidanalapangan'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Transaksi Lapangan</p>
</a>
</li>
</li>
</ul>
</li>



<li class="nav-item <? if($_GET['f']=='invoice'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
				  <a href="#" class="nav-link <? if($_GET['f']=='invoice'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="nav-icon fas fa-circle"></i>
              <p>
             Invoice
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
				 <ul class="nav nav-treeview">
				<li class="nav-item">
            <a href="?f=invoice&p=invoice&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='invoice' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Data Invoice</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="?f=invoice&p=pembayaraninvoice&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='pembayaraninvoice' ){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Pembayaran Invoice</p>
            </a>
          </li>
          	<li class="nav-item">
            <a href="?f=invoice&p=laporaninvoice&action=&y=<? echo date('Y', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='laporaninvoice' ){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Laporan Invoice</p>
            </a>
          </li>
          
				<li class="nav-item">
            <a href="?f=invoicesm&p=invoicesm&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='invoicesm' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Data Invoice SM</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="?f=invoicesm&p=pembayaraninvoicesm&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='pembayaraninvoicesm' ){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Pembayaran Invoice SM</p>
            </a>
          </li>
          	<li class="nav-item">
            <a href="?f=invoicesm&p=laporaninvoicesm&action=&y=<? echo date('Y', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='laporaninvoicesm' ){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Laporan Invoice SM</p>
            </a>
          </li>
				 </ul>
			</li>

<li class="nav-item <? if($_GET['f']=='kebun'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
				  <a href="#" class="nav-link <? if($_GET['f']=='kebun'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="nav-icon fas fa-circle"></i>
              <p>
             Kebun
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
				 <ul class="nav nav-treeview">
				<li class="nav-item">
            <a href="?f=kebun&p=transaksikebun&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='transaksikebun'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Data Transaksi Kebun</p>
            </a>
          </li>
          
          
				 </ul>
			</li>
			<li class="nav-item <? if($_GET['f']=='dataraw' or $_GET['f']=='detailraw' or  $_GET['f']=='penggajianraw' or  $_GET['f']=='pendapatanunitraw'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
				  <a href="#" class="nav-link <? if($_GET['f']=='dataraw' or $_GET['f']=='detailraw'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="nav-icon fas fa-circle"></i>
              <p>
           RAW
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
				 <ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=dataraw&p=importraw&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['f']=='dataraw' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Import Master RAW</p>
            </a>
          </li>
          
          
				 </ul>

				 <ul class="nav nav-treeview">
<li class="nav-item <? if($_GET['f']=='pendapatanunitraw'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link">
<i class="far fa-circle nav-icon"></i>
<p>
Pendapatan Unit
<i class="right fas fa-angle-left"></i>
</p>
</a>
				
	<ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=pendapatanunitraw&p=pendapatanunit&action=H&shift=H&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['shift']=='H' && $_GET['f']=='pendapatanunitraw'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Hino</p>
            </a>
          </li>
				 </ul>
				 <ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=pendapatanunitraw&p=pendapatanunit&action=SM&shift=SM&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['shift']=='SM' && $_GET['f']=='pendapatanunitraw'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>SM</p>
            </a>
          </li>
				 </ul>
	 <ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=pendapatanunitraw&p=pendapatanunit&action=SM&shift=SM U6&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['shift']=='SM U6' && $_GET['f']=='pendapatanunitraw'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>SM Euro 6</p>
            </a>
          </li>
				 </ul>
				 	 </ul>
				



				
				 <ul class="nav nav-treeview">

<li class="nav-item <? if($_GET['f']=='detailraw'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link">
<i class="far fa-circle nav-icon"></i>
<p>
Data 
<i class="right fas fa-angle-left"></i>
</p>
</a>
				 <ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=detailraw&p=kwitansiraw&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansiraw' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Data RAW</p>
            </a>
          </li>
          
          
				 </ul>
	<ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=detailraw&p=kwitansiraw&action=data&n=H&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['n']=='H'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Data Hino</p>
            </a>
          </li>
				 </ul>
				 <ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=detailraw&p=kwitansiraw&action=data&n=SM&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['n']=='SM'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Data SM</p>
            </a>
          </li>
				 </ul>
	<ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=detailraw&p=kwitansiraw&action=data&n=SM U6&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['n']=='SM U6'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Data SM Euro 6</p>
            </a>
          </li>
				 </ul>
				 	 <ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=detailraw&p=kwitansiraw&action=data&n=1, 2, NS&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['n']=='1, 2, NS'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Data Shift 1, 2, NS</p>
            </a>
          </li>
          
          
				 </ul>
				  <ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=detailraw&p=kwitansiraw&action=data&n=3&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['n']=='3'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Data Shift 3</p>
            </a>
          </li>
          
          
				 </ul>
				 </ul>
				 
				 
<ul class="nav nav-treeview">
<li class="nav-item <? if($_GET['f']=='penggajianraw'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link">
<i class="far fa-circle nav-icon"></i>
<p>
Penggajian
<i class="right fas fa-angle-left"></i>
</p>
</a>
				 <ul class="nav nav-treeview">
					 <li class="nav-item">
           <a href="?f=penggajianraw&p=gajisopir&action=H&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='gajisopir' && $_GET['action']=='H'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Gaji Hino</p>
            </a>
          </li>
				<li class="nav-item">
           <a href="?f=penggajianraw&p=gajisopir&action=SM&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='gajisopir' && $_GET['action']=='SM'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Gaji SM</p>
            </a>
          </li>
          <li class="nav-item">
           <a href="?f=penggajianraw&p=penggajian&shift=1, 2, NS&action=periode&y=<? echo date('Y', strtotime($hari_ini)); ?>&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='penggajian' && $_GET['shift']=='1, 2, NS'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Gaji Shift 1, 2, NS</p>
            </a>
          </li>
           <li class="nav-item">
           <a href="?f=penggajianraw&p=penggajian&shift=3&action=periode&y=<? echo date('Y', strtotime($hari_ini)); ?>&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='penggajian' && $_GET['shift']=='3'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Gaji Shift 3</p>
            </a>
          </li>

				 </ul>		 
				  </ul>	
			</li>
			
			
          <? } ?>
       <!-- SIPB CONTROL -->   
          <? if($session_jobT==21){ ?>
         
         <li class="nav-item <? if($_GET['i']=='hino'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link <? if($_GET['i']=='hino'){ ?>active <? }else{ ?>  <? } ?>">
<i class="nav-icon fas fa-circle"></i>
<p>
HINO
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">
<li class="nav-item <? if($_GET['di']=='dhino'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link">
<i class="far fa-circle nav-icon"></i>
<p>
Data Hino
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">
<li class="nav-item">
 <a href="?i=hino&di=dhino&f=pks&p=pks&action=" class="nav-link <? if($_GET['p']=='pks'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>PKS Asal</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hino&di=dhino&f=tongkang&p=tongkang&action=" class="nav-link <? if($_GET['p']=='tongkang'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Tongkang</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hino&di=dhino&f=tujuan&p=tujuan&action=" class="nav-link <? if($_GET['p']=='tujuan'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Tujuan</p>
</a>
</li>
<li class="nav-item">
  <a href="?i=hino&di=dhino&f=kendaraan&p=kendaraan&action=" class="nav-link <? if($_GET['p']=='kendaraan'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Kendaraan</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hino&di=dhino&f=sopir&p=sopir&action=" class="nav-link <? if($_GET['p']=='sopir' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Supir</p>
</a>
</li>
</ul>
</li>


<li class="nav-item">
 <a href="?i=hino&f=importmasterkwitansi&p=import&action=&month=<? echo date("Y-m"); ?>" class="nav-link <? if($_GET['p']=='import'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Import Master Kwitansi</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hino&f=masterkwitansi&p=kwitansi&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansi' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Master Kwitansi</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hino&f=masterkwitansi&p=kwitansi&action=sitb&num=-&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansi' && $_GET['action']=='sitb'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Kwitansi CPO</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hino&f=sopir&p=sopir&action=gajiSopir&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['action']=='gajiSopir' && $_GET['p']=='sopir'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Gaji Sopir</p>
</a>
</li>

<li class="nav-item">
 <a href="?i=hino&f=pendapatanunit&p=pendapatanunit&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['f']=='pendapatanunit'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Pendapatan Unit</p>
</a>
</li>
</ul>
</li>


        
         <li class="nav-item <? if($_GET['i']=='hdx'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link <? if($_GET['i']=='hdx'){ ?>active <? }else{ ?>  <? } ?>">
<i class="nav-icon fas fa-circle"></i>
<p>
HDX
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">

<li class="nav-item <? if($_GET['di']=='dhdx'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link">
<i class="far fa-circle nav-icon"></i>
<p>
Data HDX
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">
<li class="nav-item">
 <a href="?i=hdx&di=dhdx&f=hdxpks&p=pks&action=" class="nav-link <? if($_GET['p']=='pks'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>PKS Asal</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hdx&di=dhdx&f=hdxtongkang&p=tongkang&action=" class="nav-link <? if($_GET['p']=='tongkang'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Tongkang</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hdx&di=dhdx&f=hdxtujuan&p=tujuan&action=" class="nav-link <? if($_GET['p']=='tujuan'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Tujuan</p>
</a>
</li>
<li class="nav-item">
  <a href="?i=hdx&di=dhdx&f=hdxkendaraan&p=kendaraan&action=" class="nav-link <? if($_GET['p']=='kendaraan'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Kendaraan</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hdx&di=dhdx&f=hdxsopir&p=sopir&action=" class="nav-link <? if($_GET['p']=='sopir' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Supir</p>
</a>
</li>
</ul>
</li>


<li class="nav-item">
 <a href="?i=hdx&f=hdximportmasterkwitansi&p=hdximport&action=&month=<? echo date("Y-m"); ?>" class="nav-link <? if($_GET['p']=='hdximport'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Import Master Kwitansi</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hdx&f=hdxmasterkwitansi&p=kwitansicheck&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansicheck' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Master Kwitansi Check</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hdx&f=hdxmasterkwitansi&p=kwitansi&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansi' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Master Kwitansi</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hdx&f=hdxmasterkwitansi&p=kwitansi&action=sitb&shift=A&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansi' && $_GET['action']=='sitb'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Kwitansi CPO</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hdx&f=hdxsopir&p=sopir&action=gajiSopir&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['action']=='gajiSopir' && $_GET['p']=='sopir'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Gaji Sopir</p>
</a>
</li>


<li class="nav-item">
 <a href="?i=hdx&f=hdxpendapatanunit&p=pendapatanunit&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['f']=='hdxpendapatanunit'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Pendapatan Unit</p>
</a>
</li>

</ul>
</li>


         <li class="nav-item <? if($_GET['i']=='ul'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link <? if($_GET['i']=='ul'){ ?>active <? }else{ ?>  <? } ?>">
<i class="nav-icon fas fa-circle"></i>
<p>
Unit Luar
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">

<li class="nav-item <? if($_GET['di']=='dul'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link">
<i class="far fa-circle nav-icon"></i>
<p>
Data Unit Luar
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">

<li class="nav-item">
  <a href="?i=ul&di=dul&f=kendaraanul&p=kendaraanul&action=" class="nav-link <? if($_GET['p']=='kendaraanul'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Kendaraan</p>
</a>
</li>

</ul>
</li>

<li class="nav-item">
 <a href="?i=ul&f=importmasterkwitansiul&p=importul&action=&month=<? echo date("Y-m"); ?>" class="nav-link <? if($_GET['p']=='importul'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Import Master Kwitansi</p>
</a>
</li>

<li class="nav-item">
 <a href="?i=ul&f=masterkwitansiul&p=kwitansiul&action=&shift=A&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansiul' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Master Kwitansi Unit Luar</p>
</a>
</li>

<li class="nav-item">
<a href="?i=ul&f=masterkwitansiul&p=kwitansiul&action=sitb&num=-&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansiul' && $_GET['action']=='sitb'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Kwitansi CPO</p>
</a>
</li>

<li class="nav-item">
 <a href="?i=ul&f=pendapatanunitul&p=pendapatanunitul&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['f']=='pendapatanunitul'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Pendapatan Unit</p>
</a>
</li>

</ul>
</li>
			<li class="nav-item <? if($_GET['f']=='dataraw' or $_GET['f']=='detailraw' or  $_GET['f']=='penggajianraw'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
				  <a href="#" class="nav-link <? if($_GET['f']=='dataraw' or $_GET['f']=='detailraw'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="nav-icon fas fa-circle"></i>
              <p>
           RAW
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
				 <ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=dataraw&p=importraw&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['f']=='dataraw' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Import Master RAW</p>
            </a>
          </li>
          
          
				 </ul>



				
				 <ul class="nav nav-treeview">

<li class="nav-item <? if($_GET['f']=='detailraw'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link">
<i class="far fa-circle nav-icon"></i>
<p>
Data 
<i class="right fas fa-angle-left"></i>
</p>
</a>
				 <ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=detailraw&p=kwitansiraw&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansiraw' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Data RAW</p>
            </a>
          </li>
          
          
				 </ul>
	<ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=detailraw&p=kwitansiraw&action=data&n=H&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['n']=='H'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Data Hino</p>
            </a>
          </li>
				 </ul>
				 <ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=detailraw&p=kwitansiraw&action=data&n=SM&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['n']=='SM'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Data SM</p>
            </a>
          </li>
				 </ul>
	<ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=detailraw&p=kwitansiraw&action=data&n=SM U6&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['n']=='SM U6'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Data SM Euro 6</p>
            </a>
          </li>
				 </ul>
				 	 <ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=detailraw&p=kwitansiraw&action=data&n=1, 2, NS&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['n']=='1, 2, NS'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Data Shift 1, 2, NS</p>
            </a>
          </li>
          
          
				 </ul>
				  <ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=detailraw&p=kwitansiraw&action=data&n=3&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['n']=='3'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Data Shift 3</p>
            </a>
          </li>
          
          
				 </ul>
				 </ul>
				 
				 <ul class="nav nav-treeview">
<li class="nav-item <? if($_GET['f']=='pendapatanunitraw'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link">
<i class="far fa-circle nav-icon"></i>
<p>
Pendapatan Unit
<i class="right fas fa-angle-left"></i>
</p>
</a>
				
	<ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=pendapatanunitraw&p=pendapatanunit&action=H&shift=H&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['shift']=='H' && $_GET['f']=='pendapatanunitraw'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Hino</p>
            </a>
          </li>
				 </ul>
				 <ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=pendapatanunitraw&p=pendapatanunit&action=SM&shift=SM&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['shift']=='SM' && $_GET['f']=='pendapatanunitraw'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>SM</p>
            </a>
          </li>
				 </ul>
								   				 <ul class="nav nav-treeview">
				<li class="nav-item">
           <a href="?f=pendapatanunitraw&p=pendapatanunit&action=SM&shift=SM U6&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['shift']=='SM U6' && $_GET['f']=='pendapatanunitraw'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>SM Euro 6</p>
            </a>
          </li>
				 </ul>
				 	 </ul>

				 
<ul class="nav nav-treeview">
<li class="nav-item <? if($_GET['f']=='penggajianraw'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link">
<i class="far fa-circle nav-icon"></i>
<p>
Penggajian
<i class="right fas fa-angle-left"></i>
</p>
</a>
				 <ul class="nav nav-treeview">
					 <li class="nav-item">
           <a href="?f=penggajianraw&p=gajisopir&action=H&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='gajisopir' && $_GET['action']=='H'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Gaji Hino</p>
            </a>
          </li>
				<li class="nav-item">
           <a href="?f=penggajianraw&p=gajisopir&action=SM&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='gajisopir' && $_GET['action']=='SM'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Gaji SM</p>
            </a>
          </li>
          <li class="nav-item">
           <a href="?f=penggajianraw&p=penggajian&shift=1, 2, NS&action=periode&y=<? echo date('Y', strtotime($hari_ini)); ?>&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='penggajian' && $_GET['shift']=='1, 2, NS'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Gaji Shift 1, 2, NS</p>
            </a>
          </li>
           <li class="nav-item">
           <a href="?f=penggajianraw&p=penggajian&shift=3&action=periode&y=<? echo date('Y', strtotime($hari_ini)); ?>&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='penggajian' && $_GET['shift']=='3'){ ?>active <? }else{ ?>  <? } ?>">
              <i class="far fa-circle nav-icon"></i>
              <p>Gaji Shift 3</p>
            </a>
          </li>

				 </ul>		 
				  </ul>	
			</li>
          <? } ?>         
      <!-- sipb -->    
      
    <? if($session_jobT==20 ){ ?>  
          
         
         <li class="nav-item <? if($_GET['i']=='hino'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link <? if($_GET['i']=='hino'){ ?>active <? }else{ ?>  <? } ?>">
    
<i class="nav-icon fas fa-circle"></i>
<p>
HINO
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">
<li class="nav-item <? if($_GET['di']=='dhino'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link">
<i class="far fa-circle nav-icon"></i>
<p>
Data Hino
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">
<li class="nav-item">
 <a href="?i=hino&di=dhino&f=pks&p=pks&action=" class="nav-link <? if($_GET['p']=='pks'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>PKS Asal</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hino&di=dhino&f=tongkang&p=tongkang&action=" class="nav-link <? if($_GET['p']=='tongkang'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Tongkang</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hino&di=dhino&f=tujuan&p=tujuan&action=" class="nav-link <? if($_GET['p']=='tujuan'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Tujuan</p>
</a>
</li>
<li class="nav-item">
  <a href="?i=hino&di=dhino&f=kendaraan&p=kendaraan&action=" class="nav-link <? if($_GET['p']=='kendaraan'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Kendaraan</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hino&di=dhino&f=sopir&p=sopir&action=" class="nav-link <? if($_GET['p']=='sopir' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Supir</p>
</a>
</li>
</ul>
</li>


<li class="nav-item">
 <a href="?i=hino&f=importmasterkwitansi&p=import&action=&month=<? echo date("Y-m"); ?>" class="nav-link <? if($_GET['p']=='import'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Import Master Kwitansi</p>
</a>
</li>

<li class="nav-item">
 <a href="?i=hino&f=masterkwitansi&p=kwitansi&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansi' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Master Kwitansi</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hino&f=masterkwitansi&p=kwitansi&action=sitb&num=-&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansi' && $_GET['action']=='sitb'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Kwitansi CPO</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hino&f=sopir&p=sopir&action=gajiSopir&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['action']=='gajiSopir' && $_GET['p']=='sopir'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Gaji Sopir</p>
</a>
</li>

<li class="nav-item">
 <a href="?i=hino&f=pendapatanunit&p=pendapatanunit&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['f']=='pendapatanunit'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Pendapatan Unit</p>
</a>
</li>
</ul>
</li>


        
         <li class="nav-item <? if($_GET['i']=='hdx'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link <? if($_GET['i']=='hdx'){ ?>active <? }else{ ?>  <? } ?>">
<i class="nav-icon fas fa-circle"></i>
<p>
HDX
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">

<li class="nav-item <? if($_GET['di']=='dhdx'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link">
<i class="far fa-circle nav-icon"></i>
<p>
Data HDX
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">
<li class="nav-item">
 <a href="?i=hdx&di=dhdx&f=hdxpks&p=pks&action=" class="nav-link <? if($_GET['p']=='pks'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>PKS Asal</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hdx&di=dhdx&f=hdxtongkang&p=tongkang&action=" class="nav-link <? if($_GET['p']=='tongkang'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Tongkang</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hdx&di=dhdx&f=hdxtujuan&p=tujuan&action=" class="nav-link <? if($_GET['p']=='tujuan'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Tujuan</p>
</a>
</li>
<li class="nav-item">
  <a href="?i=hdx&di=dhdx&f=hdxkendaraan&p=kendaraan&action=" class="nav-link <? if($_GET['p']=='kendaraan'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Kendaraan</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hdx&di=dhdx&f=hdxsopir&p=sopir&action=" class="nav-link <? if($_GET['p']=='sopir' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Supir</p>
</a>
</li>
</ul>
</li>


<li class="nav-item">
 <a href="?i=hdx&f=hdximportmasterkwitansi&p=hdximport&action=&month=<? echo date("Y-m"); ?>" class="nav-link <? if($_GET['p']=='hdximport'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Import Master Kwitansi</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hdx&f=hdxmasterkwitansi&p=kwitansicheck&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansicheck' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Master Kwitansi Check</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hdx&f=hdxmasterkwitansi&p=kwitansi&action=&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansi' && $_GET['action']==''){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Master Kwitansi</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hdx&f=hdxmasterkwitansi&p=kwitansi&action=sitb&num=-&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansi' && $_GET['action']=='sitb'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Kwitansi CPO</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hdx&f=hdxsopir&p=sopir&action=gajiSopir&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['action']=='gajiSopir' && $_GET['p']=='sopir'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Gaji Sopir</p>
</a>
</li>

<li class="nav-item">
 <a href="?i=hdx&f=hdxpendapatanunit&p=pendapatanunit&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['f']=='hdxpendapatanunit'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Pendapatan Unit</p>
</a>
</li>

</ul>
</li>      
	
          
      <? } ?>    
    
        <!-- Sparepart -->    
      
    <? if($session_jobT==18 ){ ?>  
          
         
         <li class="nav-item <? if($_GET['i']=='hino'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link <? if($_GET['i']=='hino'){ ?>active <? }else{ ?>  <? } ?>">
<i class="nav-icon fas fa-circle"></i>
<p>
HINO
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">
<li class="nav-item">
  <a href="?i=hino&di=dhino&f=kendaraan&p=kendaraan&action=" class="nav-link <? if($_GET['p']=='kendaraan'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-dot-circle nav-icon"></i>
<p>Kendaraan</p>
</a>
</li>

<li class="nav-item">
<a href="?i=hino&f=masterkwitansi&p=kwitansi&action=sitb&num=-&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansi' && $_GET['action']=='sitb'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Kwitansi CPO</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hino&f=sopir&p=sopir&action=gajiSopir&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['action']=='gajiSopir' && $_GET['p']=='sopir'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Gaji Sopir</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hino&f=sparepart&p=sparepart&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='sparepart'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Spare Part</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hino&f=pendapatanunit&p=pendapatanunit&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['f']=='pendapatanunit'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Pendapatan Unit</p>
</a>
</li>
</ul>
</li>


        
         <li class="nav-item <? if($_GET['i']=='hdx'){ ?>menu-open <? }else{ ?> menu-close <? } ?>">
<a href="#" class="nav-link <? if($_GET['i']=='hdx'){ ?>active <? }else{ ?>  <? } ?>">
<i class="nav-icon fas fa-circle"></i>
<p>
HDX
<i class="right fas fa-angle-left"></i>
</p>
</a>
<ul class="nav nav-treeview">
<li class="nav-item">
<a href="?i=hdx&f=hdxmasterkwitansi&p=kwitansi&action=sitb&num=-&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['p']=='kwitansi' && $_GET['action']=='sitb'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Kwitansi CPO</p>
</a>
</li>
<li class="nav-item">
<a href="?i=hdx&f=hdxsopir&p=sopir&action=gajiSopir&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)) ?>" class="nav-link <? if($_GET['action']=='gajiSopir' && $_GET['p']=='sopir'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Gaji Sopir</p>
</a>
</li>

<li class="nav-item">
 <a href="?i=hdx&f=hdxsparepart&p=sparepart&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='sparepart'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Spare Part</p>
</a>
</li>
<li class="nav-item">
 <a href="?i=hdx&f=hdxpendapatanunit&p=pendapatanunit&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['f']=='hdxpendapatanunit'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Pendapatan Unit</p>
</a>
</li>

</ul>
</li>        
          
      <? } ?>      
        
          
<!-- Lapanganhdx	-->		 
<? if($session_jobT==19 ){ ?>
<li class="nav-item">
 <a href="?i=hdx&f=hdxpendapatanunit&p=pendapatanunit&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['f']=='hdxpendapatanunit'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Pendapatan Unit</p>
</a>
</li>
<? } ?>

        
        
          
<!-- Operasional lapangan	-->		 
<? if($session_jobT==22 ){ ?>
<li class="nav-item">
<a href="?f=danaoperasional&p=transaksidanalapangan&action=&num=Semua&a=<?php echo $tgl_pertama = date('Y-m-01', strtotime($hari_ini)); ?>&b=<?php echo $tgl_terakhir = date('Y-m-t', strtotime($hari_ini)); ?>" class="nav-link <? if($_GET['p']=='transaksidanalapangan'){ ?>active <? }else{ ?>  <? } ?>">
<i class="far fa-circle nav-icon"></i>
<p>Transaksi Lapangan</p>
</a>
</li>
<? } ?>

			<li class="nav-header">---------</li>
        </ul>
      </nav>
