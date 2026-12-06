<?php require __DIR__ . "/partials/auth.php"; ?>
<?php include("partials/menu.php") ?>
    <div class="main-content">
       <div class="wrapper">
           <h1>Manage Applicants</h1>
           <br/><br/>
           <table class="tbl-full">
               <tr>
                   <th>S.No</th>
                   <th>Full Name</th>
                   <th>User Name</th>
                   <th>ACtions</th>
               </tr>

               <tr>
                   <td>1.</td>
                   <td>Aryan Kiran</td>
                   <td>AryanKr</td>
                   <td>
                       <a href="#" class="btn-second">Update Admin</a>
                       <a href="#" class="btn-danger">Delete Admin</a>
                   </td>
               </tr>

               <tr>
                   <td>2.</td>
                   <td>Guha Priya</td>
                   <td>GuhaVk</td>
                   <td>
                       <a href="#" class="btn-second">Update Admin</a>
                       <a href="#" class="btn-danger">Delete Admin</a>
                   </td>
               </tr>
           </table>
       </div>
    </div>
<?php include("partials/footer.php") ?>