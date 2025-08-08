<?php
/* Template Name: Cities Table */
get_header();

do_action('before_cities_table');

?>
<div id="cities-search">
    <input type="text" id="search-city" placeholder="Search cities...">
</div>
<table id="cities-table">
    <thead>
        <tr><th>Country</th><th>City</th><th>Temperature</th></tr>
    </thead>
    <tbody></tbody>
</table>

<?php do_action('after_cities_table'); ?>

<script>
document.getElementById('search-city').addEventListener('input', function() {
    const query = this.value;
    fetch(ajaxurl, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: new URLSearchParams({
            action: 'search_cities',
            q: query
        })
    })
    .then(res => res.json())
    .then(data => {
        const tbody = document.querySelector('#cities-table tbody');
        tbody.innerHTML = '';
        data.forEach(row => {
            tbody.innerHTML += `<tr><td>${row.country}</td><td>${row.city}</td><td>${row.temp}°C</td></tr>`;
        });
    });
});
</script>

<?php get_footer(); ?>
