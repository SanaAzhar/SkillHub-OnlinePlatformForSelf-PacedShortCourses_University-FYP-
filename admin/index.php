<?php include('header.php'); ?>
  <body id="login">
    <div class="container">

      <form id="login_form" class="form-signin" method="post">
        <h3 class="form-signin-heading"><i class="icon-lock"></i> Admin Login Form</h3>
        <input type="text" class="input-block-level" id="usernmae" name="username" placeholder="Username" required>
        <input type="password" class="input-block-level" id="password" name="password" placeholder="Password" required>
        <button name="login" class="btn btn-info" type="submit"><i class="icon-signin icon-"></i> Sign in</button>
		<div class="pull-right">
					<button data-placement="top"  onclick="window.location='../index.php'" name="login" class="btn " type="button"><i class="icon-signin icon-large"></i> User Login</button>
				</div>
			</form>
				<script>
			jQuery(document).ready(function(){
			jQuery("#login_form").submit(function(e){
					e.preventDefault();
					var formData = jQuery(this).serialize();
					$.ajax({
						type: "POST",
						url: "login.php",
						data: formData,
						success: function(html){
						if(html=='true')
						{
						$.jGrowl("Welcome to SkillHub", { header: 'Access Granted' });
						var delay = 1000;
							setTimeout(function(){ window.location = 'dashboard.php'  }, delay);  
						 //window.location = 'dashboard.php' ;
						}
						else
						{
						$.jGrowl("Invalid Username or Password", { header: 'Login Failed' });
						}
						}
						
					});
					return false;
				});
			});
			</script>

		


    </div> <!-- /container -->
<?php include('script.php'); ?>
  </body>
</html>