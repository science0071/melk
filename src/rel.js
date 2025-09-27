
     function getData(callback) {
     
      var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
          if (this.readyState == 4 && this.status == 200) {
            const data = JSON.parse(this.responseText);
            console.log(data);
            callback(data);
          }
        };
        xmlhttp.open("GET", "./control/select.php", true);
        xmlhttp.send();
      }
      
      
      
    function show(data)
    {
     let len = data.length;
     const table = document.getElementById("myTable");
     const tbody = document.createElement("tbody");
     let num=1;
     for(let x=0; x<len; x++){
       const row = document.createElement("tr");
       row.className='row-hover';
       
       let cell0 = document.createElement("td");
       cell0.textContent = num;
       row.appendChild(cell0);
       
       let cell1 = document.createElement("td");
       cell1.className='fa';
       cell1.textContent = data[x]['address'];
       row.appendChild(cell1);
 
       // ستون منطقه
       let cell2 = document.createElement("td");
       cell2.className='fa';
       cell2.textContent = tofa(data[x]['area']);
       row.appendChild(cell2);
 
       // ستون قیمت
       let cell3 = document.createElement("td");
       cell3.className='fa';
       cell3.textContent = tofa(data[x]['price']);
       row.appendChild(cell3);
 
       // ستون سال
       let cell4 = document.createElement("td");
       cell4.className='fa';
       cell4.textContent = tofa1(data[x]['year']);
       row.appendChild(cell4);
       
       tbody.appendChild(row);
       num++;
     }
       table.appendChild(tbody);
    }
 
 
    function upToDown(data){
       const sortedData = [...data].sort((a, b) => Number(b.price) - Number(a.price));
       let len = sortedData.length;
       const table = document.getElementById("myTable3");
 
       
       // اگر tbody قبلی وجود داشت حذف کن
       const oldTbody = table.querySelector("tbody");
       if (oldTbody) {
         table.removeChild(oldTbody);
       }
       
       const tbody = document.createElement("tbody");
        let num=1;
             
       for (let x = 0; x < len; x++) {
         const row = document.createElement("tr");
         row.className = 'row-hover';
 
         let cell0 = document.createElement("td");
         cell0.textContent = num;
         row.appendChild(cell0);
         
         let cell1 = document.createElement("td");
         cell1.className='fa';
         cell1.textContent = sortedData[x]['address'];
         row.appendChild(cell1);
 
       // ستون منطقه
       let cell2 = document.createElement("td");
       cell2.className='fa';
       cell2.textContent = tofa(sortedData[x]['area']);
       row.appendChild(cell2);
 
       // ستون قیمت
       let cell3 = document.createElement("td");
       cell3.className='fa';
       cell3.textContent = tofa(sortedData[x]['price']);
       row.appendChild(cell3);
 
       // ستون سال
       let cell4 = document.createElement("td");
       cell4.className='fa';
       cell4.textContent = tofa1(sortedData[x]['year']);
       row.appendChild(cell4);
       
       tbody.appendChild(row);
       num++;
     }
    table.appendChild(tbody);
 }
 
 
 
 function downToUP(data){
       const sortedData = [...data].sort((a, b) => Number(a.price) - Number(b.price));
       let len = sortedData.length;
       const table = document.getElementById("myTable2");
 
        // اگر tbody قبلی وجود داشت حذف کن
       const oldTbody = table.querySelector("tbody");
       if (oldTbody) {
         table.removeChild(oldTbody);
       }
 
       const tbody = document.createElement("tbody");
       let num=1;
       for (let x = 0; x < len; x++) {
         const row = document.createElement("tr");
         row.className = 'row-hover';
 
         let cell0 = document.createElement("td");
         cell0.textContent = num;
         row.appendChild(cell0);
         
        
         let cell1 = document.createElement("td");
         cell1.className='fa';
         cell1.textContent = sortedData[x]['address'];
         row.appendChild(cell1);
 
       // ستون منطقه
       let cell2 = document.createElement("td");
       cell2.className='fa';
       cell2.textContent = tofa(sortedData[x]['area']);
       row.appendChild(cell2);
 
       // ستون قیمت
       let cell3 = document.createElement("td");
       cell3.className='fa';
       cell3.textContent = tofa(sortedData[x]['price']);
       row.appendChild(cell3);
 
       // ستون سال
       let cell4 = document.createElement("td");
       cell4.className='fa';
       cell4.textContent = tofa1(sortedData[x]['year']);
       row.appendChild(cell4);
       
       
       tbody.appendChild(row);
       num++;
     }
    table.appendChild(tbody);
 }
 
    getData(show);