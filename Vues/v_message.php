<div id="message">
	<?php 
        if (isset($message) && isset($stylePresentation) )  {
            echo "
                    <div class='".$stylePresentation."'> 
                        <h3 class='text-center'>".$message."</h3>
                    </div>
                 ";
        }
	?>

</div>
