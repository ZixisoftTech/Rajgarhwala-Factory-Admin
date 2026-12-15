<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <style type="text/css">
        /* General Styles */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    height: 100vh;
    background-color: #f4f4f4;
}
.container{
    display: contents;
}
/* Sidebar */
.sidebar {
    width: 250px;
    background-color: #f7931e;
    color: white;
    padding: 20px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    border-top-right-radius: 50px;
    border-bottom-right-radius: 50px;
    height: auto;
}
.header-section{
    padding: 20px;
    border-bottom: solid 2px #EAEAEA;
    margin-bottom: 10px;
}
.product-btn {
    background-color: white;
    border: none;
    padding: 10px 20px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 20px;
    border-radius: 5px;
}

/* Main Content */
.content {
    flex-grow: 1;
    padding: 20px;
}

/* Form Section */
.form-section {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
    margin-top: 30px;
}

.form-group {
    /* display: flex; */
    gap: 10px;
    margin-bottom: 10px;
}

.form-group input {
    flex: 1;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
.form-submit-btn{
    display: flex;
    justify-content: end;
}
.submit-btn {
   background-color: #DA8B14;
    color: #FFFFFF;
    border: none;
    padding: 10px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    border-radius: 10px;
}

/* Table Section */
.table-section {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    margin-top: 30px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background-color: #DA8B14;
    color: #fff;
}

th, td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}

.toggle-btn {
    background-color: green;
    color: white;
    border: none;
    padding: 5px;
    border-radius: 5px;
}

.edit-btn {
    background-color: blue;
    color: white;
    border: none;
    padding: 5px;
    border-radius: 5px;
}

.delete-btn {
    background-color: red;
    color: white;
    border: none;
    padding: 5px;
    border-radius: 5px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .form-group {
        flex-direction: column;
    }
}

    </style>
</head>
<body>
    <div class="container">