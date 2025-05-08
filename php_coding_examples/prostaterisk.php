<?php
$PYEXE='python';

if(isset($_POST['formSubmit']))
{	$aFamilyHistory = $_POST['familyHistory'];
	if(empty($aFamilyHistory)) 
        {
			echo("<p>You didn't select anything yet.</p>\n");
		} 
        else 
       if(IsChecked('familyHistory','Yes'))
        {
            echo ' You DO have a family history of prostate cancer. ';
        }
    	if(IsChecked('familyHistory','No'))
        {
            echo ' You DO NOT have a family hisory of prostate cancer. ';
        }
		{	$aancestryValue = $_POST['ancestryValue'];
		{	$arepeatValue = $_POST['repeatValue'];
		{	$ahaploValue = $_POST['haplotype'];
		}}}}

        
    function IsChecked($chkname,$value)
    {
        if(!empty($_POST[$chkname]))
        {
        if (is_array($chkname)) {
            foreach($_POST[$chkname] as $chkval)
            {
                if($chkval == $value)
                {
                    return true; 
                }
            }
        }
        return false;
    }}
    
$cmd="python getprostaterisk.py $aFamilyHistory $aancestryValue $ahaploValue $arepeatValue";
echo "Running command: $cmd";

$output=shell_exec($cmd);

echo "<pre>";
print_r($output);
echo "</pre>";

?>

<form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="post">
	<p>
		Does your family have a history of prostate cancer?<br/>
		<input type="checkbox" id = "familyHistory" name="familyHistory" value="Yes" />Yes<br />
		<input type="checkbox" id = "familyHistory" name="familyHistory" value="No" />No<br />
	</p>
	
	</p>
		Please Enter Your European Ancestry %:
		<input type=text name="ancestryValue" /br/>
	</p>
	</p>
		Select your CYP3A4/CYP3A5 haplotype:
		<select id="haplotype" name="haplotype">
			<option value = "AA">AA</option>
			<option value = "GA">GA</option>
			<option value = "AG">AG</option>
			<option value = "GG">GG</option>
		</select>
	</p>
	</p>
		Please Enter The Number of AR_GGC Repeats:
		<input type=text name="repeatValue" /br/>
	</p>

	
	<input type="submit" name="formSubmit" value="Submit" />
</FORM>

</body>
</html>