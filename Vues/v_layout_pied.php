	
	</section> 
	
	<footer>
	<?php include("vues/v_message.php"); 
	
	echo "<div> Site développé par Ilan Broustau </div>"; ?>
	</footer>

	</div> <!-- div blocPage-->
</body>
<script> function startTime() {
  var today = new Date();
  var h = today.getHours();
  var m = today.getMinutes();
  m = checkTime(m);
  document.getElementById('time').innerHTML =
  "Il est actuellement : "+h + ":" + m;
  var t = setTimeout(startTime, 500);
}
function checkTime(i) {
  if (i < 10) {i = "0" + i};  // add zero in front of numbers < 10
  return i;
}
 
startTime();
</script>
</html>
