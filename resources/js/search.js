document.getElementById('person_id').addEventListener('input', function(){
    const query = this.value;
    const table = 'people';
    const list = this.name;

    const datalist = document.getElementById(list);

    sendQuery(query, table, datalist);
    
});

document.getElementById('worker_id').addEventListener('input', function(){
    const query = this.value;
    const table = 'workers';
    const list = this.name;

    const datalist = document.getElementById(list);

    sendQuery(query, table, datalist);
    
});

document.getElementById('car_id').addEventListener('input', function(){
    const query = this.value;
    const table = 'cars';
    const list = this.name;

    const datalist = document.getElementById(list);

    sendQueryCar(query, table, datalist);
    
});



function sendQuery(query, table, datalist){
    fetch(`/search?q=${encodeURIComponent(query)}&table=${encodeURIComponent(table)}`)
        .then(response => response.json())
        .then(data => {
            datalist.innerHTML = '';

            data.forEach(item => {
                const option = document.createElement('option');
                option.value = item.id;
                option.text = item.name + ' ' + item.surname;
                datalist.appendChild(option);
            });
        });
}

function sendQueryCar(query, table, datalist){
    fetch(`/search?q=${encodeURIComponent(query)}&table=${encodeURIComponent(table)}`)
        .then(response => response.json())
        .then(data => {
            datalist.innerHTML = '';

            data.forEach(item => {
                const option = document.createElement('option');
                option.value = item.id;
                option.text = item.brand + ' ' + item.model + ' ' + item.plate_number;
                datalist.appendChild(option);
            });
        });
}