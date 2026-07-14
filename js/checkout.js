document.addEventListener("DOMContentLoaded", function(){

    const metodePembayaran =
    document.getElementById("metode_pembayaran");

    const qrisBox =
    document.getElementById("qris-box");

    if(metodePembayaran && qrisBox){

        qrisBox.style.display = "none";

        metodePembayaran.addEventListener("change", function(){

            if(this.value === "QRIS"){
                qrisBox.style.display = "block";
            }else{
                qrisBox.style.display = "none";
            }

        });

    }

});