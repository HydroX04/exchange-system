        <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar" style='background-color:<?php echo"{$theme_sidebar}"; ?>;'>

            <!-- Sidebar - Brand -->
			<div class='d-xxl-block d-xl-block d-lg-block d-md-block d-sm-none d-none'>
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
				<div class="sidebar-brand-icon d-xxl-block d-xl-block d-lg-block d-md-block d-sm-none d-none">
				<div class="text-center d-none d-md-inline">
					<button style='background-color:<?php echo"{$theme_button}"; ?>;' class="rounded-circle border-0" id="sidebarToggle"></button>
				</div>
                </div>
            </a>
			</div>
            <!-- Divider -->

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active" >
                <?php echo"<a class='nav-link' href='reroute.php?linkname=dashboard&codexuser=$codexuser'>";?>
              <i style='color:<?php echo"{$theme_font}"; ?>;' class="fa fa-tachometer" aria-hidden="true"></i>
                <span style='color:<?php echo"{$theme_font}"; ?>;'>Dashboard</span>
				</a>
            </li>
            <hr class="sidebar-divider my-0">
			<hr class="sidebar-divider my-0">
			<hr class="sidebar-divider">
            <div style='color:<?php echo"{$theme_font}"; ?>;'  class="sidebar-heading text-gray-3">
               <label class='d-xxl-block d-xl-block d-lg-block d-md-none d-sm-none d-none' >EXCHANGER APP</label>
               <label class='d-xxl-none d-xl-none d-lg-none d-md-block d-sm-block d-block' >EXCHANGER</label>
            </div>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseIncome"
                    aria-expanded="true" aria-controls="collapseIncome">
                   <i style='color:<?php echo"{$theme_font}"; ?>;' class="fa fa-level-up" aria-hidden="true"></i>
                    <span style='color:<?php echo"{$theme_font}"; ?>;'>	Income Records</span>
                </a>
                <div id="collapseIncome" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
                    <div  class="bg-gray-400 py-2 collapse-inner rounded">
                        <a href='<?php echo"reroute.php?linkname=income&codexuser=$codexuser"; ?>' class="collapse-item" href="utilities-border.html"><i class="fa fa-arrow-right text-primary" aria-hidden="true"></i>&nbsp;&nbsp;View</
					</div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseExpense"
                    aria-expanded="true" aria-controls="collapseExpense">
                   <i style='color:<?php echo"{$theme_font}"; ?>;' class="fa fa-level-down" aria-hidden="true"></i>
                    <span style='color:<?php echo"{$theme_font}"; ?>;'>Expenses Records</span>
                </a>
                <div id="collapseExpense" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
                    <div  class="bg-gray-400 py-2 collapse-inner rounded">
                        <a href='<?php echo"reroute.php?linkname=expense&codexuser=$codexuser"; ?>' class="collapse-item" href="utilities-border.html"><i class="fa fa-arrow-right text-primary" aria-hidden="true"></i>&nbsp;&nbsp;View</
					</div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseCurrencyExchanger"
                    aria-expanded="true" aria-controls="collapseCurrencyExchanger">
                   <i style='color:<?php echo"{$theme_font}"; ?>;' class="fa fa-id-card-o" aria-hidden="true"></i>
                    <span style='color:<?php echo"{$theme_font}"; ?>;'>Currecy Exchanger</span>
                </a>
                <div id="collapseCurrencyExchanger" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
                    <div  class="bg-gray-400 py-2 collapse-inner rounded">
                        <a href='<?php echo"reroute.php?linkname=exchanger&codexuser=$codexuser"; ?>' class="collapse-item" href="utilities-border.html"><i class="fa fa-exchange text-primary" aria-hidden="true"></i>&nbsp;&nbsp;Exchanger</
					</div>
                </div>
            </li>

   
			
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseFinance"
                    aria-expanded="true" aria-controls="collapseFinance">
					<i style='color:<?php echo"{$theme_font}"; ?>;' class="fa fa-money" aria-hidden="true"></i>
                    <span style='color:<?php echo"{$theme_font}"; ?>;'>Settings</span>
                </a>
                <div id="collapseFinance" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
                    <div class="bg-gray-400 py-2 collapse-inner rounded">
                        <a href='<?php echo"reroute.php?linkname=currencies&codexuser=$codexuser"; ?>' class="collapse-item" href="utilities-color.html"><i class="fa fa-usd text-primary" aria-hidden="true"></i>&nbsp;&nbsp;Currency Types</a>
						
                        <a href='<?php echo"reroute.php?linkname=income_type&codexuser=$codexuser"; ?>' class="collapse-item" href="utilities-color.html"><i class="fa fa-plus text-success" aria-hidden="true"></i>&nbsp;&nbsp;Income Types</a>
						
                        <a href='<?php echo"reroute.php?linkname=expense_type&codexuser=$codexuser"; ?>' class="collapse-item" href="utilities-color.html"><i class="fa fa-minus-circle text-danger" aria-hidden="true"></i>&nbsp;&nbsp;Expense Types</a>
					</div>
                </div>
            </li>
			<!--
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSettings"
                    aria-expanded="true" aria-controls="collapseSettings">
					<i style='color:<?php echo"{$theme_font}"; ?>;' class="fa fa-cog" aria-hidden="true"></i>
                    <span style='color:<?php echo"{$theme_font}"; ?>;'>Settings</span>
                </a>
                <div id="collapseSettings" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
                    <div class="bg-gray-400 py-2 collapse-inner rounded">
                        <a href='<?php echo"#.php?$urlchecker"; ?>' class="collapse-item" href="utilities-color.html">System Settings</a>
                    </div>
                </div>
            </li>
			-->
			<hr class="sidebar-divider my-0">
            <!-- Divider -->
            <li class="nav-item">
                 <?php echo"<a class='nav-link' href='logout.php?codexuser=$codexuser' onclick=\"if(confirm('Signing out?')){}else{return false;};\">";?>
				<i style='color:<?php echo"{$theme_font}"; ?>;' class="fa fa-sign-out" aria-hidden="true"></i>
                <span style='color:<?php echo"{$theme_font}"; ?>;'>
				Sign out
				</span>
				</a>
            </li>


            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->


            <!-- Sidebar Message -->


        </ul>
		<script>
		$(document).ready(function() {
			$(".card").css("top","0px");
			$(".clickit").click(function() {
				$(".clickit").addClass("memory");
				var href = $(this).attr('href');
				setTimeout(function() {window.location = href}, 1000);
				return false;
			});
		});
		</script>