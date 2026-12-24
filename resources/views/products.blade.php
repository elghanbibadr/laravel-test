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
            @csrf
            <label for="name"> name</label>
            <input type="text" id="name" name="name" class="form-control mb-2" >

               <label for="quantity">quantity in stock</label>
            <input type="text" id="quantity" name="quantity" class="form-control mb-2" > 

              <label for="price">price per item</label>
            <input type="text" id="price" name="price" class="form-control mb-2" > 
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
    <script>
        var tableBody=document.getElementById("table-body");
        var productForm=document.getElementById("addProductForm");

        function addCell(tr,text){
            var td=document.createElement("td");
            td.textContent=text;
            tr.appendChild(td)
        }

        function fillTable(items){
            var grandTotal=0;
            tableBody.innerHTML= "";

            for (var i=0 ; i<items.length ; i++){
                var item=items[i];
                var rowTotal=item.quantity*item.price;
                grandTotal+=rowTotal;

                var tr=document.createElement("tr");
                addCell(tr,item.name);
                addCell(tr,item.quantity);
                addCell(tr,item.price);
                addCell(tr,item.date);
                addCell(tr,rowTotal.toFixed(3));
                tableBody.appendChild(tr);

                 tableBody.innerHTML += '<tr><th colspan="4">Sum total</th><th>' +
        grandTotal.toFixed(3) + '</th></tr>';
 


                
            }
        }

      fetch('{{url("products")}}').then(function(response){
         return response.json()
      }).then(fillTable);

      productForm.addEventListener("submit",function(e){
        e.preventDefault();
        fetch('{{url("products")}}',{
            method:"POST",
            headers:{
                "Accept":"application/json"
            },
            body:new FormData(productForm)
        })
        .then(function(response){
            return response.json();
        })
        .then(function(data){
            if(data.errors){
                alert(data.message);
                return
            }
            fillTable(data);
            productForm.reset();
        })
        .catch(function(){
            alert('error saving product')
        })
      })

    </script>
</body>
</html>