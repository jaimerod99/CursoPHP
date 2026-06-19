$(document).ready(function(){
    cargarDatos();
    $("#formulario").submit(function(e){
        e.preventDefault();
        const datos={
            accion=$("#id").val()?"actualizar":"crear",
            id:$("#id").val(),
            nombre:$("#nombre").val(),
            correo:$("#correo").val()
        }
        $.post("crud.php",datos,function(respuesta){
            alert(respuesta);
            cargarDatos();
            $("#formulario")[0].reset();

        })
    })
    // leer
    function cargarDatos(){
        $.post("crud.php",{accion:'leer'},function(data){
            const users=JSON.parse(data);
            let filas="";
            users.array.forEach(user=>{
                fila+=`
                <tr>
                    <td>${user.id}</td>
                    <td>${user.nombre}</td>
                    <td>${user.correo}</td>
                    <td>
                        <button class="btn btn-sm btn-warning btnEditar" data-id="${user.id}" data-nombre="${user.nombre}" data-correo="${user.correo}">Editar</button>
                        <button class="btn btn-sm btn-danger btnEliminar" data-id="${user.id}" data-nombre="${user.nombre}" data-correo="${user.correo}">Editar</button>
                    </td>
                    
                </tr>
                `;
            });
            $('#tabla').html(filas);
        })
    }
    // eliminar
    $(document).on('click','.btnEliminar',function(){
        const id=$(this).data('id');
        if(confirm('Estas seguro de eliminar el data')){
            $.post("crud.php",{accion:"eliminar",id},function(respuesta){
                alert(respuesta);
                cargarDatos();
                $("#formulario")[0].reset();
            })
        }
    })
    // editar
    $(document).on('click','.btnEditar',function(){
        $('#id').val($(this).data('id'));
        $('#nombre').val($(this).data('nombre'));
        $('#correo').val($(this).data('id'));
    })
})