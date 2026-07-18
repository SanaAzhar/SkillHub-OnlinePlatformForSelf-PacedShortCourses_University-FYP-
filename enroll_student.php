<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>

    <body>
		<?php include('navbar_student.php'); ?>
        <div class="container-fluid">
            <div class="row-fluid">
				<?php include('enroll_student_sidebar.php'); ?>
                <div class="span9" id="content">
                     <div class="row-fluid">
					    <!-- breadcrumb -->
				
									
					     <ul class="breadcrumb">
							<li><a href="#"><b>My Class</b></a><span class="divider">/</span></li>
							<li><a href="#">Course Enrollment</a></li>
						</ul>
						 <!-- end breadcrumb -->
					 
				
					 
                        <!-- block -->
                        <div class="block">
                            <div class="navbar navbar-inner block-header">
                          Enroll a Course
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
								<!-- start of Form tag -->
                                <form method="post" id="add_class">
										<div class="control-group">
											<label>Class Name:</label>
                                          <div class="controls">
											<input type="hidden" name="session_id" value="<?php echo $session_id; ?>">
                                            <select name="class_id"  class="" required>
                                             	<option></option>
											<?php
											$query = mysqli_query($conn,"select * from class inner join teacher_class on class.class_id=teacher_class.class_id order by class_name");
											while($row = mysqli_fetch_array($query)){
											
											?>
											<option value="<?php echo $row['teacher_class_id']; ?>"><?php echo $row['class_name']; ?></option>
											<?php } ?>
                                            </select>
                                          </div>
                                        </div>
										
										<div class="control-group">
											<label>Select Course:</label>
                                          <div class="controls">
                                            <select name="subjectNteacher"  class="" required>
                                             	<option ></option>
											<?php
											$query = mysqli_query($conn,"select * from subject order by subject_code");
											while($row = mysqli_fetch_array($query)){
											
											?>
											<option value="<?php echo  $row['teacher_id']; ?>"><?php echo $row['subject_title']; ?></option>
											<?php } ?>
                                            </select>
                                          </div>
                                        </div>
										
										<div class="control-group">
											<label>Educational Year:</label>
                                          <div class="controls">
											<input id="" class="span2" type="text" class="" name="school_year" value="<?php echo date('Y'); ?>" readonly>
                                          </div>
                                        </div>
											<div class="control-group">
                                          <div class="controls">
												<button name="submit" class="btn btn-success"><i class="icon-save"></i> Submit</button>
                                          </div>
                                        </div>
                                </form>
                                <!-- end of Form tag -->
                                <?php


if (isset($_POST['submit'])){

	$id = $session_id;
    $class_id = $_POST['class_id'];
    $teacher_id = $_POST['subjectNteacher'];
   
	
	
 	$query = mysqli_query($conn,"select * from teacher_class_student where student_id = '$id'  ")or die(mysqli_error());
	$count = mysqli_num_rows($query); 
	
 	if ($count > 0){ ?>
	<script>
	 alert('You are already enrolled'); 
	</script>
	<script>
	window.location = "enroll_student.php"; 
	</script>
	
	<?php
	}else  
	{
	mysqli_query($conn,"insert into teacher_class_student (student_id,teacher_class_id,teacher_id) values('$id','$class_id','$teacher_id') ")or die(mysqli_error());

?>
<script>
 window.location = "dashboard_student.php"; 
</script>
	
	<?php
	
	}
	 
}
	?>
                                </div>
                            </div>
                        </div>
                     
                    </div>


                </div>
			
            </div>
		<?php include('footer.php'); ?>
        </div>
		<?php include('script.php'); ?>


    </body>
</html>