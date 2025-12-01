<script setup lang="ts">
import { defineProps, computed, ref } from 'vue';
import { Line } from 'vue-chartjs';
import { Chart as ChartJS, Title, Tooltip, Legend, LineElement, CategoryScale, LinearScale, PointElement, type ChartData } from 'chart.js';

ChartJS.register(Title, Tooltip, Legend, LineElement, CategoryScale, LinearScale, PointElement);

// --- INTERFACE PROPS ---
interface ChartProps {
    labels: string[];
    totalSales: number[]; 
    totalProfit: number[]; 
}

const props = defineProps<ChartProps>();

const chartData = computed<ChartData<'line'>>(() => ({
    labels: props.labels,
    datasets: [
        // Dataset 1: Total Penjualan
        {
            label: 'Total Penjualan (Rp)',
            backgroundColor: 'rgba(54, 162, 235, 0.2)', 
            borderColor: 'rgba(54, 162, 235, 1)',
            pointBackgroundColor: 'rgba(54, 162, 235, 1)',
            data: props.totalSales,
            tension: 0.4, 
            fill: false, 
            yAxisID: 'y',
        },
        // Dataset 2: Total Keuntungan
        {
            label: 'Total Keuntungan (Rp)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderColor: 'rgba(75, 192, 192, 1)',
            pointBackgroundColor: 'rgba(75, 192, 192, 1)',
            data: props.totalProfit,
            tension: 0.4, 
            fill: false,
            yAxisID: 'y',
        }
    ]
}));

const chartOptions = ref({
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: true, 
            position: 'top' as const, // ✅ KOREKSI TS: Menggunakan 'as const'
        },
        tooltip: {
             callbacks: {
                label: (context: any) => {
                    let label = context.dataset.label || '';
                    if (label) { label += ': '; }
                    if (context.parsed.y !== null) {
                        label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(context.parsed.y);
                    }
                    return label;
                }
            }
        }
    },
    scales: {
        y: {
            type: 'linear' as const,
            display: true,
            position: 'left' as const,
            title: {
                display: true,
                text: 'Nilai Transaksi (Rp)',
            },
            beginAtZero: true,
            ticks: {
                callback: function(value: any) {
                    if (value >= 1000000) {
                        return 'Rp ' + (value / 1000000).toFixed(0) + ' Jt';
                    }
                    return 'Rp ' + value.toLocaleString('id-ID');
                }
            }
        }
    }
});
</script>

<template>
    <div style="height: 400px; width: 100%;">
        <Line 
            :data="chartData" 
            :options="chartOptions" 
            aria-label="Grafik Tren Penjualan dan Keuntungan"
        />
    </div>
</template>