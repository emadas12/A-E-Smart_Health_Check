<style type="text/css">
  body {
    font-size: 5px;
    background: #0025;
}
table{
    width: 100%;
    margin: 100px auto;
    border-collapse: collapse;
    text-align: left;
}
tr {
    border-bottom: 35px solid #cbcbcb;
}
th, td{
    border: none;
    height: 70px;
    padding: 35px;
}
tr:hover {
    background: #81c9fl;
}



.input-group {
    margin: 100px 100px 100px 100px;
}
.input-group label {
    display: block;
    text-align: left;
    margin: 100px;
}
.input-group input {
    height: 100px;
    width: 200%;
    padding: 100px 100px;
    font-size: 100px;
    border-radius: 100px;
    border: 50px solid blue;
}


.out_btn {
    text-decoration: none;
    padding: 50px 50px;
    color: black
    border-radius: 50px;
    background: #200555;
}
.del_btn {
    text-decoration: none;
    padding: 50px 50px;
    color: black;
    border-radius: 300px;
    background: #800000;
}

<head>
 <style>
 table, th, td {
   border: 1px solid blue;
   <border-imagetable style="width: 50%">5544888">
 }
</style>
 </head>
 <body>
 <table style="width:70%">
   <tr>
    <th>Hematology inforamtion of the selected pateint</th>
   <th>Percentage in the body</th> 
  </tr>
<tr>
   <td> (WBC) white Blood Cells</td> 
  <td>5000 (+18) </td>
  </tr>
 <tr>
  <td>(Neut) Neutrophil</td>
  <td>35% </td>
  </tr>
  <td>(Lymph) Lymphocytes</td> 
  <td>45%</td>
  </tr>
 <tr>
  <td>(RBC) Red Blood Cells
</td>
  <td>5.5</td>
  </tr>
  <td>HCT</td> 
  <td>45% (men)</td>
  </tr>
 <tr>
  <td>UERA</td>
  <td>30</td>
  </tr>
  <td>(Hb)Hemoglobin</td> 
  <td>10 (men)</td>
  </tr>
 <tr>
  <td>Kritaninat</td>
  <td>1 (+60)</td>
  </tr>
  <td>Iron</td> 
  <td>50 (men)</td>
  </tr>
   <td>(HDL)High Density Lipoprotein</td> 
  <td>50 (men)</td>
  </tr>
   <td>Alkaline Phosphatase A</td> 
  <td>90</td>
  </tr>
 <tr>
  <head>
    <script type="text/javascript">
        function show_alert() {
            alert("10 mlg (hb) Hemoglobin ! this is a low values this is a anemia disease the reason a deficiency in iron and anemia you want to take 2 capsule (B12) in day for 1 month ");

        }
    </script>
</head>
<body>
    <input type="button" onclick="show_alert()" value=" examination and treatement of disease" />
</body>
  

</table>

</body>
  
  <?php while ($row = mysqli_fetch_array($results)) { ?>
    <tr>
      <td><?php echo $row['name']; ?></td>
      <td><?php echo $row['ID number']; ?></td>
      <td><?php echo $row['address']; ?></td>
      <td><?php echo $row['phone number']; ?></td>
      <td><?php echo $row['doctor name']; ?></td>
      <td><?php echo $row['pa']; ?></td>
      <td>
        <a href="delete.php?del=<?php echo $row['id']; ?>" class="del_btn">Delete</a>
      </td>
    </tr>
  <?php } ?>
</table>

<form>