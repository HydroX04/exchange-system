               
			   <nav class="navbar navbar-expand navbar-dark topbar static-top shadow" style='background-color:#1c1c1c;'>
					<div clsas='d-xxl-block d-xl-block d-lg-block d-md-none d-sm-none d-none' style='opacity:0.1;color:#999;font-weight:600;font-size:25px;'>
					<span class='d-xxl-block d-xl-block d-lg-block d-md-none d-sm-none d-none text-light' style='color:#fff;'>Convert MO'TO</span>
					</div>

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <ul class="navbar-nav ml-auto">
                        <!-- Nav Item - Alerts -->
                        
                        

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-light small">Logged as : <?php echo $username; ?></span>
                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <div class="dropdown-divider"></div>
                                <?php echo"<a class='dropdown-item' href='reroute.php?linkname=profile&codexuser=$codexuser'>
									<i class=\"fa fa-user fa-sm fa-fw mr-2 text-gray-400\" aria-hidden=\"true\"></i>
                                    Profile
                                </a>";?>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>