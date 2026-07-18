<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php 

?>
    <body>
	<?php include('navbar_student.php'); ?>
        <div class="container-fluid">
            <div class="row-fluid">
				
                <div class="span12" id="content">
                     <div class="row-fluid">
	                <!-- block -->
                        <div id="block_bg" class="block">
                            <div class="navbar navbar-inner block-header">
                                <div class="muted pull-left">Provide Your Feedback</div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
									<form  action="feedback_submit.php" method="post">
  									<table cellpadding="0" cellspacing="0" border="0" class="table" id="example">
										<tbody>
                                       	<?php

											$subject_query = mysqli_query($conn,"select * from feedbackQuestions")or die(mysqli_error());
											while($row = mysqli_fetch_array($subject_query)){
											$id = $row['fq_id'];
											?>
										<tr>
                                           <td> 
                                            <div style="color:blue;font-weight:bold;"> <?php echo $row['question']; ?> </div>
                                           
													<input   name='<?php echo 'question_'.$id; ?>' type="radio" value="1" required/>&nbsp; Strongly Disagree
													<input   name='<?php echo 'question_'.$id; ?>' type="radio" value="2" required/>&nbsp;Disagree
												    <input   name='<?php echo 'question_'.$id; ?>' type="radio" value="3" required/>&nbsp; Neutral
												    <input   name='<?php echo 'question_'.$id; ?>' type="radio" value="4" required/>&nbsp; Agree
													<input   name='<?php echo 'question_'.$id; ?>' type="radio" value="5" required/>&nbsp; Strongly Agree
                                                </td>
													
                                            </tr>
											
											<?php } ?>   
                              <tr><td>
                            <?php
                    $school_year_query = mysqli_query($conn,"select * from school_year order by school_year DESC")or die(mysqli_error());
                    $school_year_query_row = mysqli_fetch_array($school_year_query);
                    $school_year = $school_year_query_row['school_year'];
                    ?>
                              <input type="hidden" name="subID" value='<?php echo $_GET['subID']?>' />
                              <input type="hidden" name="eduYear" value='<?php echo $school_year; ?>' />
                              <input type="submit"   class="btn btn-success" name="submit" value="Submit">
                                            </td></tr>
										</tbody>
									</table>
									</form>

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