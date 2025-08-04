   <?php
 date_default_timezone_set('America/Tegucigalpa');

    function dayToDia($day){
        switch ($day) {
            case 'Sunday':
                return 'Domingo';
                break;
            case 'Monday':
                return 'Lunes';
                break;
            case 'Tuesday':
                return 'Martes';
                break;
            case 'Wednesday':
                return 'Miercoles';
                break;
            case 'Thursday':
                return 'Jueves';
                break;
            case 'Friday':
                return 'Viernes';
                break;
            case 'Saturday':
                return 'Sabado';
                break;
        }
    }

    function monthToMes($mes){
        switch ($mes) {
            case 'January':
                return 'Enero';
                break;
            case 'February':
                return 'Febrero';
                break;
            case 'March':
                return 'Marzo';
                break;
            case 'April':
                return 'Abril';
                break;
            case 'May':
                return 'Mayo';
                break;
            case 'June':
                return 'Junio';
                break;
            case 'July':
                return 'Julio';
                break;
            case 'August':
                return 'Agosto';
                break;
            case 'September':
                return 'Septiembre';
                break;
            case 'October':
                return 'Octubre';
                break;
            case 'November':
                return 'Noviembre';
                break;
            case 'December':
                return 'Diciembre';
                break;
        }
    }
    
    function fechaBaseDatos($fecha){
        $fecha = explode('/', $fecha);
        return $fecha[2] .'-'. $fecha[1] .'-'. $fecha[0];

    }

    function fechaIngAEsp($fecha){
        $fecha = explode('-', $fecha);
        return $fecha[2] . "/" . $fecha[1] . "/" . $fecha[0];
    }

    function fechaIngABD($fecha){
        $fecha = explode('/', $fecha);
        return $fecha[2] . "-" . $fecha[0] . "-" . $fecha[1];
    }

    function fechaBDAIng($fecha){
        $fecha = explode('-', $fecha);
        return $fecha[1] . "/" . $fecha[2] . "/" . $fecha[0];
    }

    function fechaBDAEsp($fecha){
        $fecha = explode('-', $fecha);
        return $fecha[2] . "/" . $fecha[1] . "/" . $fecha[0];
    }

    function fechaFormato($fecha){
        $fecha = explode('/', $fecha);
        $diaMes = mktime(0,0,0,rtrim($fecha[1]),trim($fecha[0]),ltrim($fecha[2]));
        $diaFormat = date("j", $diaMes) . " / " . monthToMes(date("F", $diaMes)) . " / " . date("Y", $diaMes) ;
        return $diaFormat;
    }


    function fechaFormatoDocumento($fecha){
         $fecha = explode('/', $fecha);
        $diaMes = mktime(0,0,0,rtrim($fecha[1]),trim($fecha[0]),ltrim($fecha[2]));
        $diaFullFormat = monthToMes(date("F", $diaMes)) . " DE " . date("Y", $diaMes) ;
        return mb_strtoupper($diaFullFormat);
    }
 function fechaFormatoDocumentoBD($fecha){
         $fecha = explode('-', $fecha);
        $diaMes = mktime(0,0,0,rtrim($fecha[1]),trim($fecha[2]),ltrim($fecha[0]));
        $diaFullFormat = monthToMes(date("F", $diaMes)) . " DE " . date("Y",$diaMes);
        return mb_strtoupper($diaFullFormat);
    }   
    function fechaFullFormato($fecha){
        $fecha = explode('/', $fecha);
        $diaMes = mktime(0,0,0,rtrim($fecha[1]),trim($fecha[0]),ltrim($fecha[2]));
        $diaFullFormat = dayToDia(date("l", $diaMes)) . " " . date("j", $diaMes) . ", " . monthToMes(date("F", $diaMes)) . " de " . date("Y", $diaMes) ;
        return $diaFullFormat;
    }


    function fechaFullFormatoSinDiaEnLetra($fecha){
        $fecha = explode('/', $fecha);
        $diaMes = mktime(0,0,0,rtrim($fecha[1]),trim($fecha[0]),ltrim($fecha[2]));
        $diaFullFormat = date("j", $diaMes) . ", " . monthToMes(date("F", $diaMes)) . " de " . date("Y", $diaMes) ;
        return $diaFullFormat;
    }

       function fechaFullFormatoAEs($fecha){
        $fecha = explode('-', $fecha);
        $diaMes = mktime(0,0,0,rtrim($fecha[1]),trim($fecha[2]),ltrim($fecha[0]));
        $diaFullFormat = date("j", $diaMes) . " " . monthToMes(date("F", $diaMes)) . " de " . date("Y", $diaMes) ;
        return $diaFullFormat;
    }

        function fechaFormatoFormal($fecha){
        $fecha = explode('/', $fecha);
        $diaMes = mktime(0,0,0,rtrim($fecha[1]),trim($fecha[2]),ltrim($fecha[0]));
        $diaFullFormat = date("j", $diaMes) . " días del mes de " . monthToMes(date("F", $diaMes)) . " del presente año " . date("Y", $diaMes) ;
        return mb_strtolower($diaFullFormat);
    }
    

      function fechaFormatoFormalAEs($fecha){
        $fecha = explode('-', $fecha);
        $diaMes = mktime(0,0,0,rtrim($fecha[1]),trim($fecha[2]),ltrim($fecha[0]));
        $diaFullFormat = date("j", $diaMes) . " días del mes de " . monthToMes(date("F", $diaMes)) . " del presente año " . date("Y", $diaMes) ;
        return mb_strtolower($diaFullFormat);
    }

    function fecha($fecha){
        $fecha = explode('-', $fecha);
        $diaMes = mktime(0,0,0,rtrim($fecha[1]),trim($fecha[2]),ltrim($fecha[0]));
        $diaFullFormat = date("j", $diaMes) . " de " . monthToMes(date("F", $diaMes)) . " del año " . date("Y", $diaMes) ;
        return mb_strtolower($diaFullFormat);
    }

     function fechasin($fecha){
        $fecha = explode('-', $fecha);
        $diaMes = mktime(0,0,0,rtrim($fecha[1]),trim($fecha[2]),ltrim($fecha[0]));
        $diaFullFormat = date("j", $diaMes) . " de " . monthToMes(date("F", $diaMes)) . " del " . date("Y", $diaMes) ;
        return mb_strtolower($diaFullFormat);
    }

    function anioDeFecha($fecha){
        $fecha = explode('-', $fecha);
        return $fecha[0];
    }

   
   function nuevoCodigo($codigo){
        $codigo = explode('-', $codigo);
        $nuevo = $codigo[1]+1;
        $codInicio = $codigo[0] + 1;
     
        if ($nuevo<0) {           
            return $codigo[0] . "-0000" . $nuevo;
        }
        else if ($nuevo<10) {           
            return $codigo[0] . "-000" . $nuevo;
        }
        else if ($nuevo<100) {
            return $codigo[0] . "-00" . $nuevo;  
        }
        else if ($nuevo<1000) {
            return $codigo[0] . "-0" . $nuevo; 
        } 
        else if ($nuevo>9999){

                
                if ($codInicio < 100 && $codInicio > 9){
                return "00" . $codInicio . "-0001";
                }
                else if ($codInicio >= 100 && $codInicio <= 999 ){
                return "0" . $codInicio . "-0001";
                } 
                else if ($codInicio < 10){
                return "000" . $codInicio . "-0001";
                }
                else {
                return $codInicio . "-0001";
                }
    }

        else{
            return $codigo[0] . "-" . $nuevo;
        }
    }

       function obtenerUltimoNumeroCarnet(){
        include ("conexion.php");
        $query = "SELECT MAX(CarVarIdCarnet) AS Ultimo_Codigo FROM carnets;";
        $sqlcon = mysqli_query($db, $query) or die(mysqli_error());
        $rowCodigo=mysqli_fetch_array($sqlcon);
        if(is_null($rowCodigo['Ultimo_Codigo'])){
            return "0000-0000";
        }else{
            return $rowCodigo['Ultimo_Codigo'];
        }
    }

    class EnLetras 
{ 
  var $Void = ""; 
  var $SP = " "; 
  var $Dot = "."; 
  var $Zero = "0"; 
  var $Neg = "Menos"; 
   
function ValorEnLetras($x, $Moneda )  
{ 
    $s=""; 
    $Ent=""; 
    $Frc=""; 
    $Signo=""; 
         
    if(floatVal($x) < 0) 
     $Signo = $this->Neg . " "; 
    else 
     $Signo = ""; 
     
    if(intval(number_format($x,2,'.','') )!=$x) //<- averiguar si tiene decimales 
      $s = number_format($x,2,'.',''); 
    else 
      $s = number_format($x,2,'.',''); 
        
    $Pto = strpos($s, $this->Dot); 
         
    if ($Pto === false) 
    { 
      $Ent = $s; 
      $Frc = $this->Void; 
    } 
    else 
    { 
      $Ent = substr($s, 0, $Pto ); 
      $Frc =  substr($s, $Pto+1); 
    } 

    if($Ent == $this->Zero || $Ent == $this->Void) 
       $s = "Cero "; 
    elseif( strlen($Ent) > 7) 
    { 
       $s = $this->SubValLetra(intval( substr($Ent, 0,  strlen($Ent) - 6))) .  
             "Millones " . $this->SubValLetra(intval(substr($Ent,-6, 6))); 
    } 
    else 
    { 
      $s = $this->SubValLetra(intval($Ent)); 
    } 

    if (substr($s,-9, 9) == "Millones " || substr($s,-7, 7) == "Millón ") 
       $s = $s . "de "; 

    $s = $s . $Moneda; 

    if($Frc != $this->Void) 
    { 
      switch ($Frc) {
        case '0': $Frc="exactos"; break;
        case '00': $Frc="exactos"; break;
        case '01': $Frc="Con Un centavo"; break;
        case '02': $Frc="Con Dos centavos"; break;
        case '03': $Frc="Con Tres centavos"; break;
        case '04': $Frc="Con Cuatro centavos"; break;
        case '05': $Frc="Con Cinco centavos"; break;
        case '06': $Frc="Con Seis centavos"; break;
        case '07': $Frc="Con Siete centavos"; break;
        case '08': $Frc="Con Ocho centavos"; break;
        case '09': $Frc="Con Nueve centavos"; break;
        case '10': $Frc="Con Diez centavos"; break;
        case '11': $Frc="Con Once centavos"; break;
        case '12': $Frc="Con Doce centavos"; break;
        case '13': $Frc="Con Trece centavos"; break;
        case '14': $Frc="Con Catorce centavos"; break;
        case '15': $Frc="Con Quince centavos"; break;
        case '16': $Frc="Con Dieciseis centavos"; break;
        case '17': $Frc="Con Diecisiete centavos"; break;
        case '18': $Frc="Con Dieciocho centavos"; break;
        case '19': $Frc="Con Diecinueve centavos"; break;
        case '20': $Frc="Con Veinte centavos"; break;
        case '21': $Frc="Con Veintiuno centavos"; break;
        case '22': $Frc="Con Veintidos centavos"; break;
        case '23': $Frc="Con Veintitres centavos"; break;
        case '24': $Frc="Con Veniticuatro centavos"; break;
        case '25': $Frc="Con Veinticinco centavos"; break;
        case '26': $Frc="Con Veintiseis centavos"; break;
        case '27': $Frc="Con Veintisiete centavos"; break;
        case '28': $Frc="Con Veintiocho centavos"; break;
        case '29': $Frc="Con Veintinueve centavos"; break;
        case '30': $Frc="Con Treinta centavos"; break;
        case '31': $Frc="Con Treinta y uno centavos"; break;
        case '32': $Frc="Con Treinta y dos centavos"; break;
        case '33': $Frc="Con Treinta y tres centavos"; break;
        case '34': $Frc="Con Treinta y cuatro centavos"; break;
        case '35': $Frc="Con Treinta y cinco centavos"; break;
        case '36': $Frc="Con Treinta y seis centavos"; break;
        case '37': $Frc="Con Treinta y siete centavos"; break;
        case '38': $Frc="Con Treinta y ocho centavos"; break;
        case '39': $Frc="Con Treinta y nueve centavos"; break;
        case '40': $Frc="Con Cuarenta centavos"; break;
        case '41': $Frc="Con Cuarenta y uno centavos"; break;
        case '42': $Frc="Con Cuarenta y dos centavos"; break;
        case '43': $Frc="Con Cuarenta y tres centavos"; break;
        case '44': $Frc="Con Cuarenta y cuatro centavos"; break;
        case '45': $Frc="Con Cuarenta y cinco centavos"; break;
        case '46': $Frc="Con Cuarenta y seis centavos"; break;
        case '47': $Frc="Con Cuarenta y siete centavos"; break;
        case '48': $Frc="Cuarenta y ocho centavos"; break;
        case '49': $Frc="Con Cuarenta y nueve centavos"; break;
        case '50': $Frc="Con Cincuenta centavos"; break;
        case '51': $Frc="Con Cincuenta y uno centavos"; break;
        case '52': $Frc="Con Cincuenta y dos centavos"; break;
        case '53': $Frc="Con Cincuenta y tres centavos"; break;
        case '54': $Frc="Con Cincuenta y cuatro centavos"; break;
        case '55': $Frc="Con Cincuenta y cinco centavos"; break;
        case '56': $Frc="Con Cincuenta y seis centavos"; break;
        case '57': $Frc="Con Cincuenta y siete centavos"; break;
        case '58': $Frc="Con Cincuenta y ocho centavos"; break;
        case '59': $Frc="Con Cincuenta y nueve centavos"; break;
        case '60': $Frc="Con Sesenta centavos"; break;
        case '61': $Frc="Con Sesenta y uno centavos"; break;
        case '62': $Frc="Con Sesenta y dos centavos"; break;
        case '63': $Frc="Con Sesenta y tres centavos"; break;
        case '64': $Frc="Con Sesenta y cuatro centavos"; break;
        case '65': $Frc="Con Sesenta y cinco centavos"; break;
        case '66': $Frc="Con Sesenta y seis centavos"; break;
        case '67': $Frc="Con Sesenta y siete centavos"; break;
        case '68': $Frc="Con Sesenta y ocho centavos"; break;
        case '69': $Frc="Con Sesenta y nueve centavos"; break;
        case '70': $Frc="Con Setenta centavos"; break;
        case '71': $Frc="Con Setenta y uno centavos"; break;
        case '72': $Frc="Con Setenta y dos centavos"; break;
        case '73': $Frc="Con Setenta y tres centavos"; break;
        case '74': $Frc="Con Setenta y cuatro centavos"; break;
        case '75': $Frc="Con Setenta y cinco centavos"; break;
        case '76': $Frc="Con Setenta y seis centavos"; break;
        case '77': $Frc="Con Setenta y siete centavos"; break;
        case '78': $Frc="Con Setenta y ocho centavos"; break;
        case '79': $Frc="Con Setenta y nueve centavos"; break;
        case '80': $Frc="Con Ochenta centavos"; break;
        case '81': $Frc="Con Ochenta y uno centavos"; break;
        case '82': $Frc="Con Ochenta y dos centavos"; break;
        case '83': $Frc="Con Ochenta y tres centavos"; break;
        case '84': $Frc="Con Ochenta y cuatro centavos"; break;
        case '85': $Frc="Con Ochenta y cinco centavos"; break;
        case '86': $Frc="Con Ochenta y seis centavos"; break;
        case '87': $Frc="Con Ochenta y siete centavos"; break;
        case '88': $Frc="Con Ochenta y ocho centavos"; break;
        case '89': $Frc="Con Ochenta y nueve centavos"; break;
        case '90': $Frc="Con Noventa centavos"; break;
        case '91': $Frc="Con Noventa y uno centavos"; break;
        case '92': $Frc="Con Noventa y dos centavos"; break;
        case '93': $Frc="Con Noventa y tres centavos"; break;
        case '94': $Frc="Con Noventa y cuatro centavos"; break;
        case '95': $Frc="Con Noventa y cinco centavos"; break;
        case '96': $Frc="Con Noventa y seis centavos"; break;
        case '97': $Frc="Con Noventa y siete centavos"; break;
        case '98': $Frc="Con Noventa y ocho centavos"; break;
        case '99': $Frc="Con Noventa y nueve centavos"; break;

        
        default:
          # code...
          break;
      }

       $s = $s . " " . $Frc. " "; 
       //$s = $s . " " . $Frc . "/100"; 
    } 
    // $letrass=$Signo . $s . " M.N."; 
    // return ($Signo . $s . " M.N."); 
    $letrass=$Signo . $s . " "; 
    return ($Signo . $s . " "); 
    
} 


function SubValLetra($numero)  
{ 
    $Ptr=""; 
    $n=0; 
    $i=0; 
    $x =""; 
    $Rtn =""; 
    $Tem =""; 

    $x = trim("$numero"); 
    $n = strlen($x); 

    $Tem = $this->Void; 
    $i = $n; 
     
    while( $i > 0) 
    { 
       $Tem = $this->Parte(intval(substr($x, $n - $i, 1).  
                           str_repeat($this->Zero, $i - 1 ))); 
       If( $Tem != "Cero" ) 
          $Rtn .= $Tem . $this->SP; 
       $i = $i - 1; 
    } 

     
    //--------------------- GoSub FiltroMil ------------------------------ 
    $Rtn=str_replace(" Mil Mil", " Un Mil", $Rtn ); 
    while(1) 
    { 
       $Ptr = strpos($Rtn, "Mil ");        
       If(!($Ptr===false)) 
       { 
          If(! (strpos($Rtn, "Mil ",$Ptr + 1) === false )) 
            $this->ReplaceStringFrom($Rtn, "Mil ", "", $Ptr); 
          Else 
           break; 
       } 
       else break; 
    } 

    //--------------------- GoSub FiltroCiento ------------------------------ 
    $Ptr = -1; 
    do{ 
       $Ptr = strpos($Rtn, "Cien ", $Ptr+1); 
       if(!($Ptr===false)) 
       { 
          $Tem = substr($Rtn, $Ptr + 5 ,1); 
          if( $Tem == "M" || $Tem == $this->Void) 
             ; 
          else           
             $this->ReplaceStringFrom($Rtn, "Cien", "Ciento", $Ptr); 
       } 
    }while(!($Ptr === false)); 

    //--------------------- FiltroEspeciales ------------------------------ 
    $Rtn=str_replace("Diez Un", "Once", $Rtn ); 
    $Rtn=str_replace("Diez Dos", "Doce", $Rtn ); 
    $Rtn=str_replace("Diez Tres", "Trece", $Rtn ); 
    $Rtn=str_replace("Diez Cuatro", "Catorce", $Rtn ); 
    $Rtn=str_replace("Diez Cinco", "Quince", $Rtn ); 
    $Rtn=str_replace("Diez Seis", "Dieciseis", $Rtn ); 
    $Rtn=str_replace("Diez Siete", "Diecisiete", $Rtn ); 
    $Rtn=str_replace("Diez Ocho", "Dieciocho", $Rtn ); 
    $Rtn=str_replace("Diez Nueve", "Diecinueve", $Rtn ); 
    $Rtn=str_replace("Veinte Un", "Veintiun", $Rtn ); 
    $Rtn=str_replace("Veinte Dos", "Veintidos", $Rtn ); 
    $Rtn=str_replace("Veinte Tres", "Veintitrés", $Rtn ); 
    $Rtn=str_replace("Veinte Cuatro", "Veinticuatro", $Rtn ); 
    $Rtn=str_replace("Veinte Cinco", "Veinticinco", $Rtn ); 
    $Rtn=str_replace("Veinte Seis", "Veintiseís", $Rtn ); 
    $Rtn=str_replace("Veinte Siete", "Veintisiete", $Rtn ); 
    $Rtn=str_replace("Veinte Ocho", "Veintiocho", $Rtn ); 
    $Rtn=str_replace("Veinte Nueve", "Veintinueve", $Rtn ); 

    //--------------------- FiltroUn ------------------------------ 
    If(substr($Rtn,0,1) == "M") $Rtn = "Un " . $Rtn; 
    //--------------------- Adicionar Y ------------------------------ 
    for($i=65; $i<=88; $i++) 
    { 
      If($i != 77) 
         $Rtn=str_replace("a " . Chr($i), "* y " . Chr($i), $Rtn); 
    } 
    $Rtn=str_replace("*", "a" , $Rtn); 
    return($Rtn); 
} 


function ReplaceStringFrom(&$x, $OldWrd, $NewWrd, $Ptr) 
{ 
  $x = substr($x, 0, $Ptr)  . $NewWrd . substr($x, strlen($OldWrd) + $Ptr); 
} 


function Parte($x) 
{ 
    $Rtn=''; 
    $t=''; 
    $i=''; 
    Do 
    { 
      switch($x) 
      { 
         Case 0:  $t = "Cero";break; 
         Case 1:  $t = "Un";break; 
         Case 2:  $t = "Dos";break; 
         Case 3:  $t = "Tres";break; 
         Case 4:  $t = "Cuatro";break; 
         Case 5:  $t = "Cinco";break; 
         Case 6:  $t = "Seis";break; 
         Case 7:  $t = "Siete";break; 
         Case 8:  $t = "Ocho";break; 
         Case 9:  $t = "Nueve";break; 
         Case 10: $t = "Diez";break; 
         Case 20: $t = "Veinte";break; 
         Case 30: $t = "Treinta";break; 
         Case 40: $t = "Cuarenta";break; 
         Case 50: $t = "Cincuenta";break; 
         Case 60: $t = "Sesenta";break; 
         Case 70: $t = "Setenta";break; 
         Case 80: $t = "Ochenta";break; 
         Case 90: $t = "Noventa";break; 
         Case 100: $t = "Cien";break; 
         Case 200: $t = "Doscientos";break; 
         Case 300: $t = "Trescientos";break; 
         Case 400: $t = "Cuatrocientos";break; 
         Case 500: $t = "Quinientos";break; 
         Case 600: $t = "Seiscientos";break; 
         Case 700: $t = "Setecientos";break; 
         Case 800: $t = "Ochocientos";break; 
         Case 900: $t = "Novecientos";break; 
         Case 1000: $t = "Mil";break; 
         Case 1000000: $t = "Millón";break; 
      } 

      If($t == $this->Void) 
      { 
        $i = $i + 1; 
        $x = $x / 1000; 
        If($x== 0) $i = 0; 
      } 
      else 
         break; 
            
    }while($i != 0); 
    
    $Rtn = $t; 
    Switch($i) 
    { 
       Case 0: $t = $this->Void;break; 
       Case 1: $t = " Mil";break; 
       Case 2: $t = " Millones";break; 
       Case 3: $t = " Billones";break; 
    } 
    return($Rtn . $t); 
} 

} 

//-------------- Programa principal ------------------------ 


// $total='227.67'; 
// $V=new EnLetras(); 
// $con_letra=strtoupper($V->ValorEnLetras($total,'Lempiras')); 
// echo '<b>'.$con_letra.'</b>';


?>