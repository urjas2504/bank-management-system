function validateForm()
{
    let name =
    document.getElementById("name").value;

    let phone =
    document.getElementById("phone").value;

    let deposit =
    document.getElementById("deposit").value;

    if(name=="")
    {
        alert("Enter customer name");
        return false;
    }

    if(phone.length!=10)
    {
        alert("Phone number must be 10 digits");
        return false;
    }

    if(deposit<=0)
    {
        alert("Deposit must be greater than zero");
        return false;
    }

alert("Validation Passed");
return true;
    }
