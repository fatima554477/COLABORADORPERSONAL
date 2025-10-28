<script type="text/javascript">
	
	/*filtro */

/* iniciaB1*/

		$(function() {
			load(1);
		});
		function load(page){

			
var query=$("#NOMBRE_EVENTO").val();
var NUMERO_EVENTO=$("#NUMERO_EVENTO_1").val();
var NOMBRE_EVENTO=$("#NOMBRE_EVENTO_1").val();
var FECHA_INICIO_EVENTO=$("#FECHA_INICIO_EVENTO_1").val();
var PAIS_DEL_EVENTO=$("#PAIS_DEL_EVENTO_1").val();
var CIUDAD_DEL_EVENTO=$("#CIUDAD_DEL_EVENTO_1").val();
var DEPARTAMENTO2=$("#DEPARTAMENTO2WE").val();
var NOMBRE_PERSONAL=$("#NOMBRE_PERSONAL_1").val();
var FECHA_INICIO=$("#FECHA_INICIO_1").val();
var FECHA_FINAL=$("#FECHA_FINAL_1").val();
var NUMERO_DIAS=$("#NUMERO_DIAS_1").val();
var MONTO_BONO=$("#MONTO_BONO_1").val();
var MONTO_BONO_TOTAL=$("#MONTO_BONO_TOTAL_1").val();
var VIATICOS_PERSONAL=$("#VIATICOS_PERSONAL_1").val();
var TOTAL=$("#TOTAL_1").val();
var ULTIMO_DIA=$("#ULTIMO_DIA_1").val();
var OBSERVACIONES_PERSONAL=$("#OBSERVACIONES_PERSONAL_1").val();
var PERSONAL_FECHA_ULTIMA_CARGA=$("#PERSONAL_FECHA_ULTIMA_CARGA_1").val();
var hDatosPERSONAL=$("#hDatosPERSONAL_1").val();

/*termina copiar y pegar*/
			
			var per_page=$("#per_page").val();
			var parametros = {
			"action":"ajax",
			"page":page,
			'query':query,
			'per_page':per_page,

/*inicia copiar y pegar*/
'NUMERO_EVENTO':NUMERO_EVENTO,
'NOMBRE_EVENTO':NOMBRE_EVENTO,
'FECHA_INICIO_EVENTO':FECHA_INICIO_EVENTO,
'PAIS_DEL_EVENTO':PAIS_DEL_EVENTO,
'CIUDAD_DEL_EVENTO':CIUDAD_DEL_EVENTO,
'NOMBRE_PERSONAL':NOMBRE_PERSONAL,
'FECHA_INICIO':FECHA_INICIO,
'FECHA_FINAL':FECHA_FINAL,
'NUMERO_DIAS':NUMERO_DIAS,
'MONTO_BONO':MONTO_BONO,
'MONTO_BONO_TOTAL':MONTO_BONO_TOTAL,
'VIATICOS_PERSONAL':VIATICOS_PERSONAL,
'TOTAL':TOTAL,
'ULTIMO_DIA':ULTIMO_DIA,
'OBSERVACIONES_PERSONAL':OBSERVACIONES_PERSONAL,
'PERSONAL_FECHA_ULTIMA_CARGA':PERSONAL_FECHA_ULTIMA_CARGA,
'hDatosPERSONAL':hDatosPERSONAL,
/*termina copiar y pegar*/

			'DEPARTAMENTO2':DEPARTAMENTO2
			};
			$("#loader").fadeIn('slow');
			$.ajax({
				url:'CALENDARIOCOLAB/clasesPERSONAL/controlador_filtro.php',
				type: 'POST',				
				data: parametros,
				 beforeSend: function(objeto){
				$("#loader").html("Cargando...");
			  },
				success:function(data){
					$(".datos_ajax").html(data).fadeIn('slow');
					$("#loader").html("");
				}
			})
		}
/* terminaB1*/		
		
	</script>
