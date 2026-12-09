function radioStationIsValidScheduleImage(field_id) {
    var imgpath = document.getElementById(field_id).value;

    if (imgpath != "") {
        // code to get File Extension..		
        var arr1 = new Array;
        arr1 = imgpath.split("\\");
        var len = arr1.length;
        var img1 = arr1[len - 1];
        var filext = img1.substring(img1.lastIndexOf(".") + 1);
        filext = filext.toLowerCase();

        // Checking Extension		
        if (filext == "jpg" || filext == "jpeg" || filext == "gif" || filext == "bmp" || filext == "png" || filext == "tif")
        {
            //document.getElementById('imgUser').src = imgpath;
            /*alert('Valid Image');
             return true;*/
        } else
        {
            alert("Please upload only image");
            document.getElementById(field_id).value = "";
            return false;
            //return "Please upload valid image file format";	
        }
    }
}
