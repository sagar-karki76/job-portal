<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>ERIS / <?php echo $title;?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="description" content="" />
<meta name="author" content="http://webthemez.com" />

<!-- CSS -->
<link href="<?php echo web_root; ?>plugins/home-plugins/css/bootstrap.min.css" rel="stylesheet" />
<link href="<?php echo web_root; ?>plugins/home-plugins/css/fancybox/jquery.fancybox.css" rel="stylesheet"> 
<link href="<?php echo web_root; ?>plugins/home-plugins/css/flexslider.css" rel="stylesheet" /> 
<link href="<?php echo web_root; ?>plugins/home-plugins/css/style.css" rel="stylesheet" />
<link rel="stylesheet" href="<?php echo web_root;?>plugins/font-awesome/css/font-awesome.min.css"> 
<link rel="stylesheet" href="<?php echo web_root;?>plugins/dataTables/jquery.dataTables.min.css"> 
<link rel="stylesheet" href="<?php echo web_root;?>plugins/dataTables/jquery.dataTables_themeroller.css"> 
<link href="<?php echo web_root; ?>plugins/datepicker/bootstrap-datetimepicker.min.css" rel="stylesheet" media="screen">
<link href="<?php echo web_root; ?>plugins/datepicker/datepicker3.css" rel="stylesheet" media="screen">

<!--[if lt IE 9]>
<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
<![endif]-->

<style>
#content { min-height: 400px; color: #000; }
.contentbody p { font-weight: bold; }
.login a:hover, .login a:focus { color: #00bcd4; text-decoration: none; }
.login a { font-size: 14px; color: #fff; padding: 0px; }
</style>
</head>

<body>
<div id="wrapper" class="home-page">

  <!-- Header -->
  <header>
    <div class="topbar navbar-fixed-top">
      <div class="container">
        <div class="row">
          <div class="col-md-12">      
            <p class="pull-left hidden-xs"><i class="fa fa-phone"></i>Tel No. 01-522353</p>
            <?php if (isset($_SESSION['APPLICANTID'])): 
              $sql = "SELECT count(*) as COUNTNOTIF FROM tbljob ORDER BY DATEPOSTED DESC";
              $mydb->setQuery($sql);
              $showNotif = $mydb->loadSingleResult();
              $notif = isset($showNotif->COUNTNOTIF) ? $showNotif->COUNTNOTIF : 0;

              $applicant = new Applicants();
              $appl  = $applicant->single_applicant($_SESSION['APPLICANTID']);

              $sql = "SELECT count(*) as COUNT FROM tbljobregistration 
                      WHERE PENDINGAPPLICATION=0 AND HVIEW=0 
                      AND APPLICANTID='{$appl->APPLICANTID}'";
              $mydb->setQuery($sql);
              $showMsg = $mydb->loadSingleResult();
              $msg = isset($showMsg->COUNT) ? $showMsg->COUNT : 0;
            ?>
              <p class="pull-right login">
                <a title="View Notification(s)" href="<?php echo web_root;?>applicant/index.php?view=notification">
                  <i class="fa fa-bell-o"></i> <span class="label label-success"><?php echo $notif;?></span>
                </a> |
                <a title="View Message(s)" href="<?php echo web_root;?>applicant/index.php?view=message">
                  <i class="fa fa-envelope-o"></i> <span class="label label-success"><?php echo $msg;?></span>
                </a> |
                <a title="View Profile" href="<?php echo web_root;?>applicant/">
                  <i class="fa fa-user"></i> Howdy, <?php echo $appl->FNAME.' '.$appl->LNAME;?>
                </a> |
                <a href="<?php echo web_root;?>logout.php"><i class="fa fa-sign-out"></i> Logout</a>
              </p>
            <?php else: ?>
              <p class="pull-right login">
                <a data-target="#myModal" data-toggle="modal" href="">
                  <i class="fa fa-lock"></i> Login
                </a>
              </p>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <div style="min-height: 30px;"></div>
    <div class="navbar navbar-default navbar-static-top">
      <div class="container">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
            <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
          </button>
          <a class="navbar-brand" href="<?php echo web_root; ?>index.php">Eris Job</a>
        </div>

        <div class="navbar-collapse collapse">
          <ul class="nav navbar-nav">
            <li class="<?php echo !isset($_GET['q']) ? 'active':'';?>"><a href="<?php echo web_root; ?>index.php">Home</a></li>
            <li class="dropdown">
              <a href="#" data-toggle="dropdown" class="dropdown-toggle">Job Search <b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li class="<?php if(isset($_GET['q']) && $_GET['q']=='advancesearch'){echo 'active';} ?>"><a href="<?php echo web_root; ?>index.php?q=advancesearch">Advance Search</a></li>
                <li><a href="<?php echo web_root; ?>index.php?q=search-company">Job By Company</a></li>
                <li><a href="<?php echo web_root; ?>index.php?q=search-function">Job By Function</a></li>
                <li><a href="<?php echo web_root; ?>index.php?q=search-jobtitle">Job By Title</a></li>
              </ul>
            </li>
            <li class="dropdown <?php if(isset($_GET['q']) && $_GET['q']=='category'){echo 'active';} ?>">
              <a href="#" data-toggle="dropdown" class="dropdown-toggle">Popular Jobs <b class="caret"></b></a>
              <ul class="dropdown-menu">
                <?php 
                $sql = "SELECT * FROM tblcategory LIMIT 10";
                $mydb->setQuery($sql);
                $cur = $mydb->loadResultList();
                foreach ($cur as $result):
                  $activeClass = (isset($_GET['search']) && $_GET['search']==$result->CATEGORY) ? 'active' : '';
                  echo '<li class="'.$activeClass.'"><a href="'.web_root.'index.php?q=category&search='.$result->CATEGORY.'">'.$result->CATEGORY.' Jobs</a></li>';
                endforeach; 
                ?>
              </ul>
            </li>
            <li class="<?php if(isset($_GET['q']) && $_GET['q']=='company'){echo 'active';} ?>"><a href="<?php echo web_root; ?>index.php?q=company">Company</a></li>
            <li class="<?php if(isset($_GET['q']) && $_GET['q']=='hiring'){echo 'active';} ?>"><a href="<?php echo web_root; ?>index.php?q=hiring">Hiring Now</a></li>
            <li class="<?php if(isset($_GET['q']) && $_GET['q']=='About'){echo 'active';} ?>"><a href="<?php echo web_root; ?>index.php?q=About">About Us</a></li>
            <li class="<?php if(isset($_GET['q']) && $_GET['q']=='Contact'){echo 'active';} ?>"><a href="<?php echo web_root; ?>index.php?q=Contact">Contact</a></li>
          </ul>
        </div>
      </div>
    </div>
  </header>
  <!-- End Header -->

  <?php
  if (!isset($_SESSION['APPLICANTID'])) { 
    include("login.php");
  }

  if (isset($_GET['q'])) {
    echo '<section id="inner-headline">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <h2 class="pageTitle">'.$title.'</h2>
          </div>
        </div>
      </div>
    </section>';
  }

  require_once $content;
  ?>
  
  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="row">
        <div class="col-md-4 col-sm-4">
          <div class="widget">
            <h5 class="widgetheading">Our Contact</h5>
            <address>
              <strong>Our Company</strong><br>
              Erish Jobs <br>
              Tripureshwor-11, Kathmandu<br>
                          </address>
            <p><i class="icon-phone"></i> 01-522353 <br>
            <i class="icon-envelope-alt"></i> eris@gmail.com</p>
          </div>
        </div>

        <div class="col-md-4 col-sm-4">
          <div class="widget">
            <h5 class="widgetheading">Quick Links</h5>
            <ul class="link-list">
              <li><a href="<?php echo web_root; ?>index.php">Home</a></li>
              <li><a href="<?php echo web_root; ?>index.php?q=company">Company</a></li>
              <li><a href="<?php echo web_root; ?>index.php?q=hiring">Hiring</a></li>
              <li><a href="<?php echo web_root; ?>index.php?q=About">About us</a></li>
              <li><a href="<?php echo web_root; ?>index.php?q=Contact">Contact us</a></li>
            </ul>
          </div>
        </div>

        <div class="col-md-4 col-sm-4">
          <div class="widget">
            <h5 class="widgetheading">Latest posts</h5>
            <ul class="link-list">
              <?php 
              $sql = "SELECT * FROM tblcompany c, tbljob j WHERE c.COMPANYID=j.COMPANYID ORDER BY DATEPOSTED DESC LIMIT 3";
              $mydb->setQuery($sql);
              $cur = $mydb->loadResultList();
              foreach ($cur as $result):
                echo '<li><a href="'.web_root.'index.php?q=viewjob&search='.$result->JOBID.'">'.$result->COMPANYNAME.' / '.$result->OCCUPATIONTITLE.'</a></li>';
              endforeach;
              ?>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div id="sub-footer">
      <div class="container">
        <div class="row">
          <div class="col-lg-6">
            <div class="copyright">
              <p>&copy; erisjob 2025 All rights reserved.</p>
            </div>
          </div>
          <div class="col-lg-6">
            <ul class="social-network">
              <li><a href="#" title="Facebook"><i class="fa fa-facebook"></i></a></li>
              <li><a href="#" title="Twitter"><i class="fa fa-twitter"></i></a></li>
              <li><a href="#" title="Linkedin"><i class="fa fa-linkedin"></i></a></li>
              <li><a href="#" title="Pinterest"><i class="fa fa-pinterest"></i></a></li>
              <li><a href="#" title="Google plus"><i class="fa fa-google-plus"></i></a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </footer>
</div>

<a href="#" class="scrollup"><i class="fa fa-angle-up active"></i></a>

<!-- JS -->
<script src="<?php echo web_root; ?>plugins/home-plugins/js/jquery.js"></script>
<script src="<?php echo web_root; ?>plugins/home-plugins/js/jquery.easing.1.3.js"></script>
<script src="<?php echo web_root; ?>plugins/home-plugins/js/bootstrap.min.js"></script>
<script src="<?php echo web_root; ?>plugins/dataTables/dataTables.bootstrap.min.js"></script>
<script src="<?php echo web_root; ?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo web_root; ?>plugins/datepicker/bootstrap-datepicker.js"></script>
<script src="<?php echo web_root; ?>plugins/datepicker/bootstrap-datetimepicker.js"></script>
<script src="<?php echo web_root; ?>plugins/datepicker/locales/bootstrap-datetimepicker.uk.js"></script>
<script src="<?php echo web_root; ?>plugins/input-mask/jquery.inputmask.js"></script>
<script src="<?php echo web_root; ?>plugins/input-mask/jquery.inputmask.date.extensions.js"></script>
<script src="<?php echo web_root; ?>plugins/input-mask/jquery.inputmask.extensions.js"></script>
<script src="<?php echo web_root; ?>plugins/home-plugins/js/jquery.fancybox.pack.js"></script>
<script src="<?php echo web_root; ?>plugins/home-plugins/js/jquery.fancybox-media.js"></script>
<script src="<?php echo web_root; ?>plugins/home-plugins/js/jquery.flexslider.js"></script>
<script src="<?php echo web_root; ?>plugins/home-plugins/js/animate.js"></script>
<script src="<?php echo web_root; ?>plugins/home-plugins/js/modernizr.custom.js"></script>
<script src="<?php echo web_root; ?>plugins/home-plugins/js/jquery.isotope.min.js"></script>
<script src="<?php echo web_root; ?>plugins/home-plugins/js/jquery.magnific-popup.min.js"></script>
<script src="<?php echo web_root; ?>plugins/home-plugins/js/custom.js"></script>

<script>
$(function () {
  $("#dash-table").DataTable();
  $('#dash-table2').DataTable({
    "paging": true, "lengthChange": false, "searching": false,
    "ordering": true, "info": true, "autoWidth": false
  });
});
</script>

</body>
</html>
