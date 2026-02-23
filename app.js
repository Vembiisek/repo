// Načítání dat z profile.json
fetch('profile.json')
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP chyba! Status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        // Vložení jména do <h1>
        const nameElement = document.querySelector('h1');
        if (nameElement) {
            nameElement.textContent = 'Martin Vymlátil';
        }

        // Generování seznamu dovedností
        const skillsContainer = document.querySelector('.skills');
        if (skillsContainer && data.skills) {
            skillsContainer.innerHTML = ''; // Vyčištění existujícího obsahu
            data.skills.forEach(skill => {
                const skillTag = document.createElement('div');
                skillTag.className = 'skill-tag';
                skillTag.innerHTML = `<i class="${skill.icon}"></i> ${skill.name}`;
                skillTag.style.cursor = 'pointer';
                skillTag.addEventListener('click', function(e) {
                    e.stopPropagation();
                    console.log(`Kliknutí na dovednost: ${skill.name}`);
                });
                skillsContainer.appendChild(skillTag);
            });
        }

        // Generování zájmů nebo projektů
        const interestsContainer = document.querySelector('.interests');
        if (interestsContainer && data.interests) {
            interestsContainer.innerHTML = ''; // Vyčištění existujícího obsahu
            data.interests.forEach(interest => {
                const interestCard = document.createElement('div');
                interestCard.className = 'interest-card';
                interestCard.innerHTML = `
                    <h3>${interest.title}</h3>
                    <p>${interest.description}</p>
                `;
                interestsContainer.appendChild(interestCard);
            });
        }

        console.log('Data byla úspěšně načtena a vložena do HTML', data);
    })
    .catch(error => {
        // Ošetření chyb
        console.error('Chyba při načítání nebo zpracování dat:', error);
        
        // Zobrazení chybové zprávy v konzoli
        console.warn('⚠️ Chyba: Nepodařilo se načíst data z profile.json');
        
        // Volitelně: zobrazit chybu na stránce
        const errorContainer = document.createElement('div');
        errorContainer.style.cssText = `
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 1rem;
            border-radius: 5px;
            margin: 1rem;
        `;
        errorContainer.innerHTML = `<strong>Chyba!</strong> Nepodařilo se načíst data: ${error.message}`;
        document.body.insertBefore(errorContainer, document.body.firstChild);
    });
