<?php
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename = asset.xls");
include("connection.php");
?>
<table border="1"> <!--table-->
    <thead>
        <tr>
                <th>ID</th>
                <th>asset name</th>
                <th>category </th>
                <th>loction </th>
                <th>registered date</th>
                <th>user registered</th>
                <th>status</th>
                <th>photo</th>
            </tr>
    </thead>  
    <tbody>
        <?php
        $select_all = "SELECT asset.ID , asset.A_NAME , asset.STATUS , asset.PURCHASED_DATE , asset.USER_REGISTER , asset.PHOTO , asset.REGISTRED_DATE , asset.UPDATED_DATE , location.NAME , category.C_NAME FROM asset
        JOIN location on asset.LOCATION = location.LOCATION_ID
        JOIN category ON asset.CATEGORY = category.CATEGORY_ID
        ORDER BY ID DESC ";
        $select_all_result = mysqli_query($conn , $select_all);
        while($row1 = mysqli_fetch_assoc($select_all_result)){
            echo "<tr> 
            <td>".$row1['ID']."</td>
            <td>".$row1['A_NAME']."</td>
            <td>".$row1['C_NAME']."</td>
            <td>".$row1['NAME']."</td>
            <td>".$row1['REGISTRED_DATE']."</td>
            <td>".$row1['USER_REGISTER']."</td>
            <td>".$row1['STATUS']."</td>
            <td>".$row1['PHOTO']."</td>
            </tr>";
        }
        ?>
    </tbody>
</table>