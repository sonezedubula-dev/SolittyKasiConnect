<?php
session_start();

if(!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - Solitty KasiConnect</title>

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            background: #f5f5f5;
            color: #333;
        }

        .dashboard-container{
            display: flex;
            min-height: 100vh;
        }

        .sidebar{
            width: 250px;
            background:linear-gradient(#FF4E50, #FF9A00, #F9D423 );
            color:white;
            padding: 25px;
        }

        .sidebar h2{
            margin-bottom: 35px;
            color: #FF9A00;
        }

        .sidebar a{
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
            font-weight: bold;
            border-radius: 8px;
        }

        .sidebar a:hover{
            color: #FF9A00;
        }

        .main-content{
            flex: 1;
            padding: 30px;
        }

        .dashboard-header{
            margin-bottom: 30px;
        }

        .dashboard-header h1{
            color: #FF4E50;
            margin-bottom: 10px;
        }

        .stats-container{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card{
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
        }

        .stat-card h3{
            margin-bottom: 12px;
            color: #666;
        }

        .stat-card p{
            font-size: 30px;
            font-weight: bold;
            color: #FF4E50;
        }

        .table-section{
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
        }

        .table-section h2{
            margin-bottom: 20px;
            color: white;
        }

        table{
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td{
            padding: 15px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        table th{
            background: #f2f2f2;
        }

        .action-btn{
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            margin-right: 5px;
        }

        .edit-btn{
            background: #FF9A00;
            color: white;

        }

        .delete-btn{
            background: #FF4E50;
            color: white;
        }

        .add-btn{
            background: linear-gradient(#FF4E50, #FF9A00, #F9D423 );
            color: white;
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            margin-bottom: 20px;
            cursor: pointer;
            font-weight: bold;
        }

        .add-btn:hover{
            background: black;
        }

        @media(max-width:768px){

            .dashboard-container{
                flex-direction: column;
            }

            .sidebar{
                width: 100%;
            }

            table{
                font-size: 14px;
            }

            table th,
            table td{
                padding: 10px;
            }

        }

    </style>

</head>

<body>

<div class="dashboard-container">

    
    <div class="sidebar">

        <h2>Solitty Admin</h2>

        <a href="#">Dashboard</a>
        <a href="#">Manage Products</a>
        <a href="#">Manage Users</a>
        <a href="#">Orders</a>
        <a href="#">Reports</a>
        <a href="index.php">Back to Website</a>

    </div>



    
    <div class="main-content">

        <div class="dashboard-header">

            <h1>Admin Dashboard</h1>

            <p>
                Manage products, users and marketplace activities.
            </p>

        </div>



        
        <div class="stats-container">

            <div class="stat-card">

                <h3>Total Users</h3>

                <p>245</p>

            </div>

            <div class="stat-card">

                <h3>Total Products</h3>

                <p>120</p>

            </div>

            <div class="stat-card">

                <h3>Orders</h3>

                <p>78</p>

            </div>

            <div class="stat-card">

                <h3>Reports</h3>

                <p>6</p>

            </div>

        </div>



        
        <div class="table-section">

            <button class="add-btn">
                Add Product
            </button>

            <h2>Recent Products</h2>

            <table>

                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>

                <tr>
                    <td>Bunny Chow</td>
                    <td>Food & Beverages</td>
                    <td>R45</td>
                    <td>Active</td>

                    <td>

                        <button class="action-btn edit-btn">
                            Edit
                        </button>

                        <button class="action-btn delete-btn">
                            Delete
                        </button>

                    </td>
                </tr>

                <tr>
                    <td>Handmade Blanket</td>
                    <td>Handmade Products</td>
                    <td>R275</td>
                    <td>Active</td>

                    <td>

                        <button class="action-btn edit-btn">
                            Edit
                        </button>

                        <button class="action-btn delete-btn">
                            Delete
                        </button>

                    </td>
                </tr>

                <tr>
                    <td>Streetwear</td>
                    <td>Beauty & Fashion</td>
                    <td>R130</td>
                    <td>Pending</td>

                    <td>

                        <button class="action-btn edit-btn">
                            Edit
                        </button>

                        <button class="action-btn delete-btn">
                            Delete
                        </button>

                    </td>
                </tr>

            </table>

        </div>

    </div>

</div>

<script>

const editButtons = document.querySelectorAll(".edit-btn");

editButtons.forEach(button => {

    button.addEventListener("click", function(){

alert("Edit feature will be available in the next version.")

    });

});
const deleteButtons = document.querySelectorAll(".delete-btn");
 deleteButtons.forEach(button => {


  button.addEventListener("click", function(){


    if(confirm("Are you sure you want to delete this product?")){

        const row = this.closest("tr");
        alert("Product deleted successfully.");
        row.remove();

    }
   });
   
});


</script>

</body>
</html>