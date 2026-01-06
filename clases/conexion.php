<?php 

	class conexion 
	{
		
		function __construct()
		{
			# code...
		}

		private $servidor = "10.19.2.50";
		private $usuario = "sa";
		private $password = "Schott01";

		public function conexionSchott(){
			$conexion = new PDO('sqlsrv:Server=10.19.2.50;Database=SCHOTT_TEST', 'sa', 'Schott01');
			return $conexion;
		}

		public function conexionAudits(){
			$conexion = new PDO('sqlsrv:Server=10.19.2.50;Database=AUDITORIAS', 'sa', 'Schott01');
			return $conexion;
		}		

	}
	

	
 ?>