
        <div class="sidebar" id="sidebar">
            <div class="sidebar-inner slimscroll">
                <div id="sidebar-menu" class="sidebar-menu">
                    <ul>
                        <li class="menu-title">Main</li>
                        <!-- class="active" -->
                        <!-- <li> -->
                        <li class="<?php if($page =='index'){ echo 'active';}?>"> 
                            <a href="index"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a>
                        </li>     
                        <li class="<?php if($page =='attendance'){ echo 'active';}?>">
                            <a href="attendance"><i class="fa fa-hospital-o"></i> <span>Office Attendance</span></a>

                        </li>

                        <li class="<?php if($page =='visitor-qrcode'){ echo 'active';}?>">
                            <a href="visitor-logs"><i class="fa fa-users"></i> <span>Visitor's Attendance</span></a>

                        </li> 
			
						<li class="submenu">
							<a href="#"><i class="fa fa-flag-o"></i> <span> Reports </span> <span class="menu-arrow"></span></a>
							<ul style="display: none;">
								<li class="<?php if($page =='export-reports'){ echo 'active';}?>"><a href="export-reports"> Export Database </a></li>
								<li class="<?php if($page =='import-reports'){ echo 'active';}?>"><a href="import-reports"> Import Database </a></li>
							</ul>
						</li>

                        <li class="<?php if($page =='BulkSms'){ echo 'active';}?>">
                            <a href="bulkSms"><i class="fa fa-bullhorn"></i> <span>Broadcast</span></a>
                        </li>


                        <li class="<?php if($page =='Add'){ echo 'active';}?>">
                            <a href="add_staff"><i class="fa fa-plus-square"></i> <span>Add Staff</span></a>
                        </li>
                        
                        
                        <li class="<?php if($page =='Face'){ echo 'active';}?>">
                            <a href="face/register"><i class="fa fa-camera-retro"></i> <span>Face Verification Register</span></a>
                        </li>

                        <li class="<?php if($page =='work'){ echo 'active';}?>">
                            <a href="set-work-hours"><i class="fa fa-briefcase"></i> <span>Work Hours</span></a>
                        </li>        

                         <li class="<?php if($page =='Payroll'){ echo 'active';}?>">
                            <a href="payroll"><i class="fa fa-book"></i> <span>Payroll</span></a>
                        </li>

           <!--              <li class="<?php #if($page =='roll'){ echo 'active';}?>">
                            <a href="payroll"><i class="fa fa-book"></i> <span>Payroll</span></a>
                        </li> -->

                        <!-- <li class="submenu"> -->
<!--                             <a href="#"><i class="fa fa-book"></i> <span>  </span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;"> -->
                                <!-- <li class="<?php #if($page =='Payroll'){ echo 'active';}?>"><a href="payroll"> Payroll </a></li> -->
<!--                                 <li class="<?php #if($page =='Payslip'){ echo 'active';}?>"><a href="payslip"> Payslip </a></li>
                             </ul>-->
                        <!-- </li> -->

                        <li class="<?php if($page =='settings'){ echo 'active';}?>">
                            <a href="settings"><i class="fa fa-cog"></i> <span>Settings</span></a>
                        </li>
<!-- 
                        <li class="<?php #if($page ==''){ echo 'active';}?>">
                            <a href="QrcodeScanner"><i class="fa fa-qrcode"></i> <span>Qrcode Scanner</span></a>
                        </li> -->

      
                    </ul>
                </div>
            </div>
        </div>