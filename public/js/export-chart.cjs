const exporter = require('highcharts-export-server');
const fs = require('fs');

const chartOptions = JSON.parse(process.argv[2]);
const outputPath = process.argv[3] || 'chart.png';

exporter.initPool();

const options = {
    type: 'png',
    options: chartOptions
};

exporter.export(options, (err, res) => {
    if (err) {
        console.error('Export failed:', err);
    } else {
        const imageData = Buffer.from(res.data, 'base64');
        fs.writeFileSync(outputPath, imageData);
        console.log('Chart exported to:', outputPath);
    }
    exporter.killPool();
});