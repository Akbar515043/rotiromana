fetch("api/grafik_penjualan.php")
.then(response => response.json())
.then(data => {

    console.log(data);

    const labels = [];
    const totals = [];

    data.forEach(item => {
        labels.push(item.tanggal);
        totals.push(parseInt(item.total));
    });

    const ctx = document.getElementById("salesChart");

    new Chart(ctx,{
        type:"bar",

        data:{
            labels:labels,
            datasets:[{
                label:"Penjualan",
                data:totals,
                borderWidth:1
            }]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,

            scales:{
                y:{
                    beginAtZero:true
                }
            }
        }
    });

})
.catch(error=>{

    console.log(error);

});