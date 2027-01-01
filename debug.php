<?php 
session_start();

?>
<h1>DEBUG - Sessions actuelles</h1>

<pre id="sessions"></pre>

<script>
    const sessions = <?php echo json_encode($_SESSION); ?>;
    
</script>

<script src="./js/debug.js"></script>

<!-- //b. Une page Session Actuelle avec comme titre DEBUG qui servira à montrer toutes les sessions
//en mode debug. Cette page doit être en JS  -->
