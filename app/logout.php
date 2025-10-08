<?php
  session_start();
  session_destroy();

  ?><script type="text/javascript">alert('Anda Keluar dari Laman <?php echo $level['level'] ?>'); window.location.href="../pages/"</script><?php


?>
