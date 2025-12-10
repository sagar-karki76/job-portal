<section id="banner">
  <!-- Slider -->
  <div id="main-slider" class="flexslider">
    <ul class="slides">
      <li>
        <img src="<?php echo web_root; ?>plugins/home-plugins/img/slides/1.jpg" alt="" />
        <div class="flex-caption">
          <h3>Find Your Dream Job</h3> 
          <p>Explore opportunities that match your skills and passion</p> 
        </div>
      </li>
      <li>
        <img src="<?php echo web_root; ?>plugins/home-plugins/img/slides/2.jpg" alt="" />
        <div class="flex-caption">
          <h3>Build Your Career</h3> 
          <p>Connect with top companies and grow professionally</p> 
        </div>
      </li>
    </ul>
  </div>
  <!-- end slider -->
</section>

<section id="call-to-action-2">
  <div class="container">
    <div class="row">
      <div class="col-md-10 col-sm-9">
        <h3>Your Next Opportunity Awaits</h3>
        <p>Our portal connects job seekers with trusted employers. Search by company, role, or industry, and take the next step toward your professional goals. Stay informed about trending jobs and upcoming vacancies tailored to your experience and interests.</p>
      </div>
    </div>
  </div>
</section>

<section id="content">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="aligncenter"><h2 class="aligncenter">Featured Companies</h2></div>
        <br/>
      </div>
    </div>

    <?php 
    $sql = "SELECT * FROM `tblcompany`";
    $mydb->setQuery($sql);
    $comp = $mydb->loadResultList();

    foreach ($comp as $company) {
    ?>
      <div class="col-sm-4 info-blocks">
        <i class="icon-info-blocks fa fa-building-o"></i>
        <div class="info-blocks-in">
          <h3><?php echo $company->COMPANYNAME;?></h3>
          <p>Address: <?php echo $company->COMPANYADDRESS;?></p>
          <p>Contact: <?php echo $company->COMPANYCONTACTNO;?></p>
          <p><a href="<?php echo web_root;?>index.php?q=search-company&company=<?php echo $company->COMPANYID;?>">View Jobs</a></p>
        </div>
      </div>
    <?php } ?> 
  </div>
</section>

<section class="section-padding gray-bg">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="section-title text-center">
          <h2>Popular Job Categories</h2>  
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <?php 
        $sql = "SELECT * FROM `tblcategory`";
        $mydb->setQuery($sql);
        $cur = $mydb->loadResultList();

        foreach ($cur as $result) {
          echo '<div class="col-md-3" style="font-size:15px;padding:5px">* <a href="'.web_root.'index.php?q=category&search='.$result->CATEGORY.'">'.$result->CATEGORY.'</a></div>';
        }
        ?>
      </div>
    </div>
  </div>
</section>

<section id="content-3-10" class="content-block data-section nopad content-3-10">
  <div class="image-container col-sm-6 col-xs-12 pull-left">
    <div class="background-image-holder"></div>
  </div>

  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6 col-sm-offset-6 col-xs-12 content">
        <div class="editContent">
          <h3>Our Team Supports Your Career</h3>
        </div>
        <div class="editContent" style="height:235px;">
          <p>
            &nbsp;&nbsp;Our dedicated team helps connect job seekers with the right opportunities. We provide guidance, career tips, and resources to make your job search efficient and effective.<br/><br/>
            &nbsp;&nbsp;We collaborate with top companies to bring you roles that match your skills, interests, and career goals. Our mission is to empower you to succeed and grow professionally.<br/><br/>
            &nbsp;&nbsp;From resume support to interview preparation, we ensure you have the tools to land your dream job.
          </p>
        </div> 
      </div>
    </div>
  </div>
</section>

<div class="about home-about">
  <div class="container">
    <div class="row">
      <div class="col-md-4">
        <div class="block-heading-two">
          <h3><span>Programs & Resources</span></h3>
        </div>
        <p>Explore our career development programs, skill-building workshops, and online resources to improve your employability and stay ahead in the competitive job market.</p>
      </div>
      <div class="col-md-4">
        <div class="block-heading-two">
          <h3><span>Latest Job News</span></h3>
        </div>
        <div class="panel-group" id="accordion-alt3">
          <div class="panel"> 
            <div class="panel-heading">
              <h4 class="panel-title">
                <a data-toggle="collapse" data-parent="#accordion-alt3" href="#collapseOne-alt3">
                  <i class="fa fa-angle-right"></i> Job Trends & Insights
                </a>
              </h4>
            </div>
            <div id="collapseOne-alt3" class="panel-collapse collapse">
              <div class="panel-body">
                Stay updated with the latest trends in the job market, including in-demand skills and emerging career opportunities.
              </div>
            </div>
          </div>
          <div class="panel">
            <div class="panel-heading">
              <h4 class="panel-title">
                <a data-toggle="collapse" data-parent="#accordion-alt3" href="#collapseTwo-alt3">
                  <i class="fa fa-angle-right"></i> Resume & Interview Tips
                </a>
              </h4>
            </div>
            <div id="collapseTwo-alt3" class="panel-collapse collapse">
              <div class="panel-body">
                Learn how to create strong resumes, prepare for interviews, and impress potential employers.
              </div>
            </div>
          </div>
          <div class="panel">
            <div class="panel-heading">
              <h4 class="panel-title">
                <a data-toggle="collapse" data-parent="#accordion-alt3" href="#collapseThree-alt3">
                  <i class="fa fa-angle-right"></i> Career Growth Advice
                </a>
              </h4>
            </div>
            <div id="collapseThree-alt3" class="panel-collapse collapse">
              <div class="panel-body">
                Insights on career progression, promotions, and professional development to help you reach your goals.
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="block-heading-two">
          <h3><span>Testimonials</span></h3>
        </div>  
        <div class="testimonials">
          <div class="active item">
            <blockquote>
              <p>"Thanks to this portal, I found the perfect job within weeks! The resources and guidance were invaluable." </p>
            </blockquote>
            <div class="carousel-info">
              <img alt="" src="img/team4.jpg" class="pull-left">
              <div class="pull-left">
                <span class="testimonials-name">Sara Karki</span>
                <span class="testimonials-post">Software Engineer</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
