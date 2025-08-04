function fecha(){
    var mes=document.getElementById("mes2").value;
    if(mes=="Seleccione un mes"){
        $("#convmes").val("0").value;
    }
    else
    if(mes=="Enero"){
        $("#convmes").val("1").value;
    }
    else
        if(mes=="Febrero"){
            $("#convmes").val("2").value;
    }
    else
        if(mes=="Marzo"){
            $("#convmes").val("3").value;
    }
    else
        if(mes=="Abril"){
            $("#convmes").val("4").value;
    }
    else
if(mes=="Mayo"){
    $("#convmes").val("5").value;
    }
    else
        if(mes=="Junio"){
$("#convmes").val("6").value;
    }
    else
        if(mes=="Julio"){
$("#convmes").val("7").value;
    }
    else
        if(mes=="Agosto"){
$("#convmes").val("8").value;
    }
    else
        if(mes=="Septiembre"){
$("#convmes").val("9").value;
    }
    else
        if(mes=="Octubre"){
$("#convmes").val("10").value;
    }
    else
        if(mes=="Noviembre"){
$("#convmes").val("11").value;
    }
    else
        if(mes=="Diciembre"){
$("#convmes").val("12").value;
    }


}
function fecha2(){
    var ano=document.getElementById("ano").value;
        if(ano=="Seleccione un año"){
$("#ano1").val(0).value;
    }
    else
    {
        $("#ano1").val(ano).value;
    }
}
