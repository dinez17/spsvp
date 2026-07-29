
    $('input').attr('autocomplete','off');
 var reloading = sessionStorage.getItem("reloading");
       
       if (reloading=="insert") {
           sessionStorage.removeItem("reloading");
         $('#insert').toast('show');
       }
       if (reloading=="insertfailed") {
           sessionStorage.removeItem("reloading");
         $('#insertfailed').toast('show');
       }
       else if (reloading=="update") {
           sessionStorage.removeItem("reloading");
         $('#update').toast('show');
       }
       else if (reloading=="delete") {
           sessionStorage.removeItem("reloading");
         $('#delete').toast('show');
       }
