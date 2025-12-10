<section id="content">
    <div class="container content">    

        <?php check_message(); ?>      

        <form class="form-horizontal wow fadeInDown" action="process.php?action=register" method="POST">
            
            <h2 class="mb-4">Personal Info</h2>

            <!-- Firstname -->
            <div class="form-group row">
                <label class="col-md-3 control-label" for="FNAME">Firstname:</label>
                <div class="col-md-5">
                  <input type="hidden" name="JOBID"
       value="<?php echo isset($_GET['job']) ? htmlspecialchars($_GET['job']) : ''; ?>">
                    <input class="form-control input-sm" id="FNAME" name="FNAME" placeholder="Firstname" type="text" autocomplete="off">
                </div>
            </div>

            <!-- Lastname -->
            <div class="form-group row">
                <label class="col-md-3 control-label" for="LNAME">Lastname:</label>
                <div class="col-md-5">
                    <input class="form-control input-sm" id="LNAME" name="LNAME" placeholder="Lastname" autocomplete="off">
                </div>
            </div>

            <!-- Middle Name -->
            <div class="form-group row">
                <label class="col-md-3 control-label" for="MNAME">Middle Name:</label>
                <div class="col-md-5">
                    <input class="form-control input-sm" id="MNAME" name="MNAME" placeholder="Middle Name" autocomplete="off">
                </div>
            </div>

            <!-- Address -->
            <div class="form-group row">
                <label class="col-md-3 control-label" for="ADDRESS">Address:</label>
                <div class="col-md-5">
                    <textarea class="form-control input-sm" id="ADDRESS" name="ADDRESS" placeholder="Address" required></textarea>
                </div>
            </div>

            <!-- Gender -->
            <div class="form-group row">
                <label class="col-md-3 control-label">Sex:</label>
                <div class="col-md-5">
                    <label class="radio-inline"><input type="radio" name="optionsRadios" value="Female" checked> Female</label>
                    <label class="radio-inline"><input type="radio" name="optionsRadios" value="Male"> Male</label>
                </div>
            </div>

            <!-- Date of Birth -->
            <div class="form-group row">
                <label class="col-md-3 control-label">Date of Birth:</label>
                <div class="col-md-5">
                    <div class="row">
                        <div class="col-md-4">
                            <select class="form-control input-sm" name="month">
                                <option>Month</option>
                                <?php
                                $mon = array('Jan'=>1,'Feb'=>2,'Mar'=>3,'Apr'=>4,'May'=>5,'Jun'=>6,'Jul'=>7,'Aug'=>8,'Sep'=>9,'Oct'=>10,'Nov'=>11,'Dec'=>12);
                                foreach ($mon as $month => $value) {
                                    echo '<option value="'.$value.'">'.$month.'</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <select class="form-control input-sm" name="day">
                                <option>Day</option>
                                <?php 
                                for ($d=1; $d<=31; $d++) {
                                    echo '<option value="'.$d.'">'.$d.'</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <select class="form-control input-sm" name="year">
                                <option>Year</option>
                                <?php 
                                for ($yr=date("Y"); $yr>=1900; $yr--) {
                                    echo '<option value="'.$yr.'">'.$yr.'</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Place of Birth -->
            <div class="form-group row">
                <label class="col-md-3 control-label" for="BIRTHPLACE">Place of Birth:</label>
                <div class="col-md-5">
                    <textarea class="form-control input-sm" id="BIRTHPLACE" name="BIRTHPLACE" placeholder="Place of Birth" required></textarea>
                </div>
            </div>

            <!-- Contact Number -->
            <div class="form-group row">
                <label class="col-md-3 control-label" for="TELNO">Contact No.:</label>
                <div class="col-md-5">
                    <input class="form-control input-sm" id="TELNO" name="TELNO" placeholder="Contact No." type="text" required>
                </div>
            </div>

            <!-- Civil Status -->
            <div class="form-group row">
                <label class="col-md-3 control-label" for="CIVILSTATUS">Civil Status:</label>
                <div class="col-md-5">
                    <select class="form-control input-sm" id="CIVILSTATUS" name="CIVILSTATUS">
                        <option value="none">Select</option>
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                        <option value="Widow">Widow</option>
                    </select>
                </div>
            </div>

            <!-- Email -->
            <div class="form-group row">
                <label class="col-md-3 control-label" for="EMAILADDRESS">Email Address:</label>
                <div class="col-md-5">
                    <input type="email" class="form-control input-sm" id="EMAILADDRESS" name="EMAILADDRESS" placeholder="Email Address">
                </div>
            </div>

            <!-- Username -->
            <div class="form-group row">
                <label class="col-md-3 control-label" for="USERNAME">Username:</label>
                <div class="col-md-5">
                    <input class="form-control input-sm" id="USERNAME" name="USERNAME" placeholder="Username">
                </div>
            </div>

            <!-- Password -->
            <div class="form-group row">
                <label class="col-md-3 control-label" for="PASS">Password:</label>
                <div class="col-md-5">
                    <input class="form-control input-sm" id="PASS" name="PASS" type="password" placeholder="Password">
                </div>
            </div>

            <!-- Degree -->
            <div class="form-group row">
                <label class="col-md-3 control-label" for="DEGREE">Educational Attainment:</label>
                <div class="col-md-5">
                    <input class="form-control input-sm" id="DEGREE" name="DEGREE" placeholder="Educational Attainment">
                </div>
            </div>

            <!-- Terms -->
            <div class="form-group row">
                <div class="col-md-8 col-md-offset-3">
                    <label><input type="checkbox" required> I agree with the <a href="#">terms and conditions</a></label>
                </div>
            </div>

            <!-- Button -->
            <div class="form-group row">
                <div class="col-md-8 col-md-offset-3">
                    <button class="btn btn-primary btn-sm" name="btnRegister" type="submit">
                        <span class="fa fa-save"></span> Save
                    </button>
                </div>
            </div>

        </form>
    </div>
</section>
