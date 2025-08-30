fetch('/Rugs-For-Pugs/Dev_Files/Data/Animals.json')
  .then(response => response.json())
  .then(data => {
    const container = document.getElementById('table-container');

    // Build the table
    const table = document.createElement('table');
    table.className = 'animal-table';

    // Create table header
    table.innerHTML = `
      <thead>
        <tr>
          <th>Image</th>
          <th>Name</th>
          <th>Breed</th>
          <th>Age</th>
          <th>Gender</th>
          <th>Vaccinated</th>
          <th>Sterilised</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody></tbody>
    `;

    const tbody = table.querySelector('tbody');

    // Add rows for each pet
    data.forEach(pet => {
      const row = document.createElement('tr');
      row.innerHTML = `
        <td><img src="${pet.image}" alt="${pet.name}" style="width:80px;height:auto;"></td>
        <td>${pet.name}</td>
        <td>${pet.breed}</td>
        <td>${pet.age}</td>
        <td>${pet.gender}</td>
        <td>${pet.vaccinated ? 'yes' : 'no'}</td>
        <td>${pet.sterilised ? 'yes' : 'no'}</td>
        <td><a href="#" class="btn">Adopt</a></td>
      `;
      tbody.appendChild(row);
    });

    container.appendChild(table);
  })
  .catch(err => console.error('Error loading pets:', err));
