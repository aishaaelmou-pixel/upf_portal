<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Document Officiel - {{ $documentType }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1e293b;
            margin: 0;
            padding: 40px;
            background: #fff;
        }
        .border-wrap {
            border: 8px solid #2B4C8C;
            padding: 40px;
            height: 900px;
            position: relative;
        }
        .inner-border {
            border: 2px solid #e2e8f0;
            padding: 40px;
            height: 810px;
        }
        .header {
            text-align: center;
            margin-bottom: 50px;
        }
        .logo {
            font-size: 32px;
            font-weight: 800;
            color: #2B4C8C;
            margin-bottom: 10px;
            letter-spacing: 2px;
        }
        .republic {
            font-size: 14px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 30px;
        }
        .doc-title {
            font-size: 36px;
            font-weight: 700;
            color: #0f172a;
            text-transform: uppercase;
            margin: 40px 0;
            letter-spacing: 3px;
        }
        .content {
            font-size: 18px;
            line-height: 1.8;
            text-align: center;
            margin-bottom: 50px;
        }
        .student-name {
            font-size: 28px;
            font-weight: bold;
            color: #2B4C8C;
            margin: 20px 0;
            text-transform: uppercase;
        }
        .details {
            font-size: 16px;
            color: #334155;
            margin-top: 30px;
        }
        .footer {
            position: absolute;
            bottom: 80px;
            left: 80px;
            right: 80px;
            display: table;
            width: 100%;
        }
        .signature-box {
            display: table-cell;
            width: 50%;
            text-align: center;
        }
        .qr-box {
            display: table-cell;
            width: 50%;
            text-align: right;
            vertical-align: bottom;
        }
        .seal {
            width: 120px;
            height: 120px;
            border: 4px solid #dc2626;
            border-radius: 50%;
            display: inline-block;
            line-height: 110px;
            color: #dc2626;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
            transform: rotate(-15deg);
            opacity: 0.8;
        }
        .watermark {
            position: absolute;
            top: 30%;
            left: 20%;
            font-size: 150px;
            color: rgba(43, 76, 140, 0.03);
            transform: rotate(-45deg);
            z-index: -1;
            font-weight: 900;
            user-select: none;
        }
        .eidas {
            font-size: 10px;
            color: #94a3b8;
            margin-top: 10px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="border-wrap">
        <div class="watermark">UPF PORTAL</div>
        <div class="inner-border">
            <div class="header">
                <div class="republic">République Algérienne Démocratique et Populaire<br>Ministère de l'Enseignement Supérieur et de la Recherche Scientifique</div>
                <div class="logo">UNIVERSITÉ UPF</div>
            </div>

            <div class="header">
                <div class="doc-title">
                    @if($documentType == 'diplome_numerique')
                        DIPLÔME DE LICENCE
                    @elseif($documentType == 'certificat_scolarite')
                        CERTIFICAT DE SCOLARITÉ
                    @elseif($documentType == 'attestation_reussite')
                        ATTESTATION DE RÉUSSITE
                    @else
                        RELEVÉ DE NOTES OFFICIEL
                    @endif
                </div>
            </div>

            <div class="content">
                Nous, Président de l'Université UPF, soussigné,<br>
                attestons par la présente que :
                
                <div class="student-name">{{ $student->user->name ?? 'Étudiant Inconnu' }}</div>
                
                <div class="details">
                    Né(e) le : <strong>{{ $student->birth_date ? $student->birth_date->format('d/m/Y') : '—' }}</strong><br>
                    CNE / Matricule : <strong>{{ $student->cne ?? '—' }}</strong><br>
                    Inscrit(e) en : <strong>{{ $student->group?->filiere?->name ?? '—' }}</strong><br>
                    Niveau : <strong>{{ $student->group?->level ?? '—' }}</strong>
                </div>

                <div style="margin-top: 40px; font-weight: 500;">
                    @if($documentType == 'diplome_numerique')
                        A validé l'ensemble des crédits requis et obtient le grade de Licence avec mention.
                    @elseif($documentType == 'certificat_scolarite')
                        Est régulièrement inscrit(e) dans notre établissement pour l'année universitaire en cours.
                    @elseif($documentType == 'attestation_reussite')
                        A satisfait aux conditions de réussite de l'année en cours.
                    @else
                        Ce document fait foi des résultats académiques obtenus par l'étudiant.
                    @endif
                </div>
            </div>

            <div class="footer">
                <div class="signature-box">
                    <p style="margin-bottom: 20px; font-weight: bold; color: #64748b;">Le Président de l'Université</p>
                    <div class="seal">UPF OFFICIEL</div>
                    <div class="eidas">
                        Document signé électroniquement.<br>
                        Certificat eIDAS valide.<br>
                        Généré le {{ now()->format('d/m/Y à H:i') }}
                    </div>
                </div>
                <div class="qr-box">
                    <div style="width: 100px; height: 100px; border: 1px solid #cbd5e1; display: inline-block; background: #f8fafc;">
                        <!-- Simulated QR Code placeholder -->
                        <div style="font-size: 10px; color: #94a3b8; text-align: center; margin-top: 40px;">QR CODE<br>VÉRIFICATION</div>
                    </div>
                    <div style="font-size: 10px; color: #94a3b8; margin-top: 5px;">Réf: UPF-{{ strtoupper(uniqid()) }}</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
