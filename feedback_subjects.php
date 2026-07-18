<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
    <body>
		<?php include('navbar_student.php'); ?>
        <div class="container-fluid">
            <div class="row-fluid">
				<?php include('feedback_sidebar.php'); ?>
                <div class="span9" id="content">
                     <div class="row-fluid">
					    <!-- breadcrumb -->
				
									
					     <ul class="breadcrumb">
						<?php
						$school_year_query = mysqli_query($conn,"select * from school_year order by school_year DESC")or die(mysqli_error());
						$school_year_query_row = mysqli_fetch_array($school_year_query);
						$school_year = $school_year_query_row['school_year'];
						?>
							<li><a href="#"><b>My Class</b></a><span class="divider">/</span></li>
							<li><a href="#">Educational Year <?php echo $school_year_query_row['school_year']; ?></a></li>
                            <li> / Feedback</li>
						</ul>
						 <!-- end breadcrumb -->
					 
				
					 
                        <!-- block -->
                        <div class="block">
                            <div class="navbar navbar-inner block-header">
                            <span class="">Pending Feedbacks</span> 
                                <div id="" class="muted pull-right">

									<?php
                                    $submitedFeedback_query = mysqli_query($conn,"select DISTINCT subject_id from feedbackscore where student_id='$session_id' and feedback_year='$school_year' ")or die(mysqli_error());
                                    $submitedFeedback_row = mysqli_fetch_array($submitedFeedback_query);
                                    $subject_id = $submitedFeedback_row['subject_id'];
                                    
                                    $query = mysqli_query($conn,"select * from teacher_class_student
														LEFT JOIN teacher_class ON teacher_class.teacher_class_id = teacher_class_student.teacher_class_id 
														LEFT JOIN class ON class.class_id = teacher_class.class_id 
														LEFT JOIN subject ON subject.subject_id = teacher_class.subject_id
														LEFT JOIN teacher ON teacher.teacher_id = teacher_class.teacher_id
														where student_id=$session_id AND subject.subject_id NOT IN (select DISTINCT subject_id from feedbackscore where student_id='$session_id' and feedback_year='$school_year' ) 
														")or die(mysqli_error());
														$count = mysqli_num_rows($query);
									?>
									<span class="badge badge-info"><?php echo $count; ?></span>
								</div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
								
  										<ul	 id="da-thumbs" class="da-thumbs">
													<?php
														if ($count != '0'){
														while($row = mysqli_fetch_array($query)){
														$id = $row['subject_id'];	
													?>
											<li>
												<a href="feedback_form.php?subID=<?php echo $id; ?>">
														<img src ="admin/uploads/feedback.png" width="124" height="140" class="img-polaroid">
													<div>
													<span>
													<p><?php echo $row['class_name']; ?></p>
													
													</span>
													</div>
                                                    </a>	
												
                                                    <p class="class"><?php echo $row['subject_title']; ?></p>
                                                    <p class="subject">(<?php echo $row['subject_code']; ?>)</p>
												    <p class="subject"><?php echo $row['firstname']." ".$row['lastname']?></p>
												
											
											</li>
								
			
									<?php }}else{ ?>
									<div class="alert alert-info"><i class="icon-info-sign"></i> No data found </div>
									<?php } ?>	
									</ul>
						
                                </div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div>


                </div>
			
            </div>
		<?php include('footer.php'); ?>
        </div>
		<?php include('script.php'); ?>
    </body>
</html>