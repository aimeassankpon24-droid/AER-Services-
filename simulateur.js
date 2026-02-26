document.addEventListener('DOMContentLoaded', () => {
    const initialInput = document.getElementById('initialDeposit');
    const monthlyInput = document.getElementById('monthlyDeposit');
    const yearsInput   = document.getElementById('years');
    const tabBtns      = document.querySelectorAll('.tab-btn');

    // Taux alignés sur les 3 profils : Jeune 20%, Salarié 25%, Indépendant 27%
    let rate = 0.25;

    const ctx = document.getElementById('retirementChart').getContext('2d');
    let chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [
                {
                    label: 'Capital total',
                    data: [],
                    borderColor: '#f59e0b',
                    borderWidth: 3,
                    pointRadius: 0,
                    fill: true,
                    backgroundColor: 'rgba(245,158,11,0.12)',
                    tension: 0.4
                },
                {
                    label: 'Montant versé',
                    data: [],
                    borderColor: '#64748b',
                    borderWidth: 2,
                    borderDash: [6, 4],
                    pointRadius: 0,
                    fill: false,
                    tension: 0.1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    display: true,
                    labels: { color: '#94a3b8', font: { size: 12 }, boxWidth: 20 }
                },
                tooltip: {
                    callbacks: {
                        label: ctx => ctx.dataset.label + ' : ' + Math.round(ctx.parsed.y).toLocaleString('fr-FR') + ' €'
                    }
                }
            },
            scales: {
                y: {
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    ticks: {
                        color: '#94a3b8',
                        callback: v => v >= 1000000
                            ? (v/1000000).toFixed(1) + ' M€'
                            : v >= 1000 ? (v/1000).toFixed(0) + ' K€' : v + ' €'
                    }
                },
                x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
            }
        }
    });

    function updateSim() {
        const initial = parseFloat(initialInput.value);
        const monthly = parseFloat(monthlyInput.value);
        const years   = parseInt(yearsInput.value);

        document.getElementById('val-initial').innerText = initial.toLocaleString('fr-FR');
        document.getElementById('val-monthly').innerText = monthly.toLocaleString('fr-FR');
        document.getElementById('val-years').innerText   = years;

        let total    = initial;
        let invested = initial;
        const capitalPoints  = [Math.round(initial)];
        const investedPoints = [Math.round(initial)];
        const labels = ['Départ'];

        for (let i = 1; i <= years; i++) {
            for (let m = 0; m < 12; m++) {
                total = (total + monthly) * (1 + rate / 12);
                invested += monthly;
            }
            capitalPoints.push(Math.round(total));
            investedPoints.push(Math.round(invested));

            // Labels : chaque année jusqu'à 20 ans, puis tous les 5 ans
            if (years <= 20 || i % 5 === 0 || i === years) {
                labels.push(i + ' an' + (i > 1 ? 's' : ''));
            } else {
                labels.push('');
            }
        }

        const gains = total - invested;
        const multiplier = (total / invested).toFixed(1);

        document.getElementById('totalCapital').innerText   = Math.round(total).toLocaleString('fr-FR') + ' €';
        document.getElementById('totalInvested').innerText  = Math.round(invested).toLocaleString('fr-FR') + ' €';
        document.getElementById('totalGains').innerText     = '+' + Math.round(gains).toLocaleString('fr-FR') + ' €';

        // Multiplicateur si l'élément existe
        const multEl = document.getElementById('multiplier');
        if (multEl) multEl.innerText = 'x' + multiplier;

        chart.data.labels = labels;
        chart.data.datasets[0].data = capitalPoints;
        chart.data.datasets[1].data = investedPoints;
        chart.update('active');
    }

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            tabBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            rate = parseFloat(btn.dataset.rate);
            updateSim();
        });
    });

    [initialInput, monthlyInput, yearsInput].forEach(input => {
        input.addEventListener('input', updateSim);
    });

    updateSim();
});
