<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Réclamation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            margin-bottom: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 30px;
            color: #333333;
        }
        .info-card {
            background-color: #f8f9fa;
            border-left: 4px solid #764ba2;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .info-item {
            margin-bottom: 10px;
        }
        .info-label {
            font-weight: bold;
            color: #555;
            display: inline-block;
            width: 120px;
        }
        .message-box {
            background-color: #ffffff;
            border: 1px solid #e1e4e8;
            padding: 20px;
            border-radius: 6px;
            margin-top: 20px;
        }
        .btn {
            display: inline-block;
            background-color: #764ba2;
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: bold;
            margin-top: 25px;
            text-align: center;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #888;
            border-top: 1px solid #e1e4e8;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            background-color: #28a745;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Nouvelle Réclamation</h1>
        </div>
        <div class="content">
            <p>Bonjour,</p>
            <p>Une nouvelle réclamation a été soumise sur la plateforme <strong>Polished Gems</strong>.</p>
            
            <div class="info-card">
                <div class="info-item">
                    <span class="info-label">Étudiant :</span>
                    <?= htmlspecialchars($studentName) ?>
                </div>
                <div class="info-item">
                    <span class="info-label">Email :</span>
                    <a href="mailto:<?= htmlspecialchars($studentEmail) ?>" style="color: #764ba2;"><?= htmlspecialchars($studentEmail) ?></a>
                </div>
                <div class="info-item">
                    <span class="info-label">Section :</span>
                    <?= htmlspecialchars($sectionName) ?>
                </div>
                <div class="info-item">
                    <span class="info-label">Priorité :</span>
                    <span style="color: <?= $data['priority'] === 'urgent' ? '#dc3545' : ($data['priority'] === 'high' ? '#fd7e14' : '#28a745') ?>; font-weight: bold;">
                        <?= ucfirst($data['priority']) ?>
                    </span>
                </div>
            </div>

            <h3 style="color: #333; margin-bottom: 15px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                <?= htmlspecialchars($data['title']) ?>
            </h3>
            
            <div class="message-box">
                <?= nl2br(htmlspecialchars($data['content'])) ?>
            </div>

            <div style="text-align: center;">
                <a href="<?= $reclamationUrl ?>" class="btn">Voir la réclamation</a>
            </div>
        </div>
        <div class="footer">
            <p>Cet email a été envoyé automatiquement par le système de gestion des réclamations.</p>
            <p>&copy; <?= date('Y') ?> Polished Gems</p>
        </div>
    </div>
</body>
</html>
