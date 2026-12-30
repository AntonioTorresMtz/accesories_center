<script>
		var evita=0;
      $(function(){
      // Clona la fila oculta que tiene los campos base, y la agrega al final de la tabla
      $("#adicional").on('click', function(){
        $("#tabla tbody tr:eq(0)").clone().removeClass('fila-fija').appendTo("#tabla");
        evita= evita+1;
      });
     
      // Evento que selecciona la fila y la elimina 
      $(document).on("click",".eliminar",function(){
        if(evita > 0){
          var parent = $(this).parents().get(0);
          $(parent).remove();
          evita = evita - 1;
        }
      });
    });

  var evitaTipo=0;
    $(function(){
      // Clona la fila oculta que tiene los campos base, y la agrega al final de la tabla
      $("#adicionalTipo").on('click', function(){
        $("#tablaTipo tbody tr:eq(0)").clone().removeClass('fila-fija').appendTo("#tablaTipo");
        evitaTipo= evitaTipo+1;
      });
     
      // Evento que selecciona la fila y la elimina 
      $(document).on("click",".eliminarTipo",function(){
      if(evitaTipo > 0){
          var parent = $(this).parents().get(0);
          $(parent).remove();
          evitaTipo = evitaTipo - 1;
        }
      });
    });

  </script>

  <script>
$(document).ready(function () {

    // Abrir modal y asignar el ID del faltante
    $('.btn-encargado').click(function () {
        let id = $(this).data('id');

        $('#id_encargado').val(id);
    });

    // Confirmar que se completó el faltante
    $('.btn-completado').click(function () {

        let id = $(this).data('id');

        Swal.fire({
            title: '¿Faltante completado?',
            text: '¿Estás seguro de marcar este faltante como completado?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, completar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {

            if (result.isConfirmed) {
                $('#id_completado').val(id);
                $('#formCompletado').submit();
            }

        });

    });

});
</script>

<div class="pie">
    
</div>
</body>
</html>