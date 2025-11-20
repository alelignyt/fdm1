
<?php
require_once "db.php";

$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : "0";
$qry = "delete from office where id='$id'";
$res = mysql_query($qry);

if($res){
header("location:updateOffice.php");
} 
else{
?>
<script type="text/javascript">
alert("Unable to delete!");
</script>
<?php
}
?>