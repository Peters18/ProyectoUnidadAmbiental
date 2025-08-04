function fecha(){
    var mes=document.getElementById("mes2").value;
    if(mes=="Seleccione un mes"){
        $("#convmes").val("0").value;
    }
    else
    if(mes=="enero"){
        $("#convmes").val("1").value;
    }
    else
        if(mes=="febrero"){
            $("#convmes").val("2").value;
    }
    else
        if(mes=="marzo"){
            $("#convmes").val("3").value;
    }
    else
        if(mes=="abril"){
            $("#convmes").val("4").value;
    }
    else
if(mes=="mayo"){
    $("#convmes").val("5").value;
    }
    else
        if(mes=="junio"){
$("#convmes").val("6").value;
    }
    else
        if(mes=="julio"){
$("#convmes").val("7").value;
    }
    else
        if(mes=="agosto"){
$("#convmes").val("8").value;
    }
    else
        if(mes=="septiembre"){
$("#convmes").val("9").value;
    }
    else
        if(mes=="octubre"){
$("#convmes").val("10").value;
    }
    else
        if(mes=="noviembre"){
$("#convmes").val("11").value;
    }
    else
        if(mes=="diciembre"){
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
