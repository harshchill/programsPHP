<?php
if(isset($_GET['v'])){
    echo "You sent: ".htmlspecialchars($_GET['v']);
}else{
    echo '<form method="get"><input name="v"><input type="submit"></form>';
}
?>