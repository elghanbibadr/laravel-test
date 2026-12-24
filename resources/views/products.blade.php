<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>add product form</title>
</head>
<body>
    
    <div class="container">
        <h1>Add product form</h1>

        <form id="addProductForm">
            <label for="name"> name</label>
            <input type="text" id="name" class="form-control mb-2" >

               <label for="quantity">quantity in stock</label>
            <input type="text" id="quantity" class="form-control mb-2" > 

              <label for="price">price per item</label>
            <input type="text" id="price" class="form-control mb-2" > 
              <button type="submit" class="btn mb-4 btn-secondary">save</button>
        </form>
              
        <table class="table table-bordered mt-10">
          <thead>
            <tr>
                <th>product name</th>
                <th>quantity in stock </th>
                <th>price per item</th>
                <th>datetime submited</th>
                <th>total value number</th>


            </tr>
          </thead>
          <tbody id="table-body">

          </tbody>
        </table>

    </div>
</body>
</html>