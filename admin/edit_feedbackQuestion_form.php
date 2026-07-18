<div class="row-fluid">
       <a href="feedback_questions.php" class="btn btn-info"><i class="icon-plus-sign icon-large"></i> Add New Question</a>
                        <!-- block -->
                        <div class="block">
                            <div class="navbar navbar-inner block-header">
                                <div class="muted pull-left">Edit Question</div>
                            </div>
							<?php
							$query = mysqli_query($conn,"select * from feedbackQuestions where fq_id = '$get_id'")or die(mysqli_error());
							$row = mysqli_fetch_array($query);
							?>
                            <div class="block-content collapse in">
                                <div class="span12">
								<form method="post">
										<div class="control-group">
                                          <div class="controls">
                                            <input name="question" value="<?php echo $row['question']; ?>" class="input focused" id="focusedInput" type="text" placeholder = "Question" required>
                                          </div>
                                        </div>
										
									
											<div class="control-group">
                                          <div class="controls">
												<button name="update" class="btn btn-success"><i class="icon-save icon-large"></i></button>

                                          </div>
                                        </div>
                                </form>
								</div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div><?php
if (isset($_POST['update'])){
$question = $_POST['question'];

mysqli_query($conn,"update feedbackQuestions set question = '$question' where fq_id = '$get_id' ")or die(mysqli_error());
?>

<script>
window.location = "feedback_questions.php";
</script>
<?php

}
?>