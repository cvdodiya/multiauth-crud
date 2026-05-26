<!DOCTYPE html>
<html>
<head>

    <title>Products</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

</head>

<body>

<div class="container mt-5">

    <!-- HEADER -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Products</h2>

        <div>

            <a href="{{ route('admin.dashboard') }}"
               class="btn btn-secondary">
                Dashboard
            </a>

            <a href="{{ route('admin.logout') }}"
               class="btn btn-danger">
                Logout
            </a>

            <button class="btn btn-primary"
                    id="addProductBtn"
                    data-bs-toggle="modal"
                    data-bs-target="#productModal">

                Add Product

            </button>

        </div>

    </div>

    <!-- PRODUCT TABLE -->

    <table class="table table-bordered"
           id="productTable">

        <thead>

        <tr>

            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th width="180">Action</th>

        </tr>

        </thead>

        <tbody>

        @foreach($products as $product)

            <tr id="row_{{$product->id}}">

                <td>{{$product->id}}</td>

                <td>{{$product->name}}</td>

                <td>{{$product->price}}</td>

                <td>

                    <button class="btn btn-warning editBtn"
                            data-id="{{$product->id}}">

                        Edit

                    </button>

                    <button class="btn btn-danger deleteBtn"
                            data-id="{{$product->id}}">

                        Delete

                    </button>

                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

</div>

<!-- MODAL -->

<div class="modal fade"
     id="productModal"
     tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Product Form
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <!-- VALIDATION ERROR BOX -->

                <div class="alert alert-danger d-none"
                     id="errorBox">
                </div>

                <form id="productForm">

                    @csrf

                    <input type="hidden"
                           id="product_id">

                    <!-- NAME -->

                    <div class="mb-3">

                        <label>Name</label>

                        <input type="text"
                               id="name"
                               class="form-control">

                    </div>

                    <!-- PRICE -->

                    <div class="mb-3">

                        <label>Price</label>

                        <input type="text"
                               id="price"
                               class="form-control">

                    </div>

                    <button class="btn btn-primary">
                        Save
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- JS -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>

let table = $('#productTable').DataTable();


// CSRF TOKEN

$.ajaxSetup({

    headers: {

        'X-CSRF-TOKEN':
            $('meta[name="csrf-token"]').attr('content')

    }

});


// RESET FORM ON ADD BUTTON CLICK

$('#addProductBtn').click(function(){

    $('#productForm')[0].reset();

    $('#product_id').val('');

    $('#errorBox')
        .addClass('d-none')
        .html('');

});


// STORE & UPDATE

$('#productForm').submit(function(e){

    e.preventDefault();

    $('#errorBox')
        .addClass('d-none')
        .html('');

    let name = $('#name').val().trim();

    let price = $('#price').val().trim();


    // FRONTEND VALIDATION

    if(name == ''){

        toastr.error('Product name is required');

        return false;
    }

    if(price == ''){

        toastr.error('Price is required');

        return false;
    }

    if(isNaN(price)){

        toastr.error('Price must be numeric');

        return false;
    }


    let id = $('#product_id').val();

    let url = id
        ? '/admin/products/' + id
        : '/admin/products';

    let type = id
        ? 'PUT'
        : 'POST';


    $.ajax({

        url:url,

        type:type,

        data:{
            name:name,
            price:price
        },

        success:function(response){

            toastr.success(response.message);

            $('#productForm')[0].reset();

            $('#product_id').val('');

            $('#productModal').modal('hide');

            setTimeout(function(){

                location.reload();

            },1000);

        },

        error:function(xhr){

            if(xhr.status === 422){

                let errors = xhr.responseJSON.errors;

                let html = '';

                $.each(errors, function(key, value){

                    html += '<p>'+value[0]+'</p>';

                });

                $('#errorBox')
                    .removeClass('d-none')
                    .html(html);

            }

        }

    });

});


// EDIT

$(document).on('click', '.editBtn', function(){

    let id = $(this).data('id');

    $.get('/admin/products/'+id+'/edit', function(data){

        $('#product_id').val(data.id);

        $('#name').val(data.name);

        $('#price').val(data.price);

        $('#productModal').modal('show');

    });

});


// DELETE

$(document).on('click', '.deleteBtn', function(){

    if(confirm('Delete Product?')){

        let id = $(this).data('id');

        $.ajax({

            url:'/admin/products/'+id,

            type:'DELETE',

            success:function(response){

                table
                    .row($('#row_'+id))
                    .remove()
                    .draw();

                toastr.success(response.message);

            }

        });

    }

});

</script>

</body>
</html>