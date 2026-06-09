{{--
    Aperçu HTML de la carte d'identification — même design que le PDF.
    Variables requises : $user, $roleLabel, $roleColor, $roleBg, $initials, $extraLabel, $extraValue, $qrSvgHtml
--}}
<div style="
    width: 340px;
    height: 214px;
    position: relative;
    background: #ffffff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.12);
    border: 1px solid #e2e8f0;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
">
    <!-- Bande latérale gauche -->
    <div style="
        position: absolute; left: 0; top: 0; bottom: 0; width: 72px;
        background: {{ $roleColor }};
        display: flex; flex-direction: column; align-items: center;
        padding-top: 12px;
    ">
        <div style="
            background: rgba(255,255,255,0.25);
            border-radius: 6px;
            padding: 4px 7px;
            font-size: 10px;
            font-weight: 900;
            color: #fff;
            letter-spacing: .06em;
            margin-bottom: auto;
        ">UPF</div>
        <div style="
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            font-size: 7px;
            font-weight: 900;
            color: rgba(255,255,255,0.85);
            text-transform: uppercase;
            letter-spacing: .1em;
            margin-bottom: 36px;
        ">{{ $roleLabel }}</div>
        <div style="
            width: 14px; height: 14px; border-radius: 50%;
            background: rgba(255,255,255,0.25);
            margin-bottom: 14px;
        "></div>
    </div>

    <!-- Contenu principal -->
    <div style="position: absolute; left: 72px; top: 0; right: 0; bottom: 0; padding: 12px 12px 12px 14px;">

        <!-- Header -->
        <div style="border-bottom: 1px solid #e2e8f0; padding-bottom: 7px; margin-bottom: 9px;">
            <div style="font-size: 9px; font-weight: 900; color: {{ $roleColor }};">Université Privée de Fès</div>
            <div style="font-size: 7px; color: #94a3b8;">UPF Portal · Carte d'identification officielle</div>
        </div>

        <!-- Corps -->
        <div style="display: flex; gap: 10px;">
            <!-- Infos -->
            <div style="flex: 1; min-width: 0;">
                <!-- Avatar -->
                <div style="
                    width: 34px; height: 34px; border-radius: 50%;
                    background: {{ $roleColor }};
                    color: #fff;
                    font-size: 11px; font-weight: 900;
                    display: flex; align-items: center; justify-content: center;
                    margin-bottom: 6px;
                ">{{ $initials }}</div>

                <!-- Badge rôle -->
                <div style="
                    display: inline-block;
                    background: {{ $roleBg }};
                    border: 1px solid {{ $roleColor }};
                    border-radius: 4px;
                    padding: 1px 6px;
                    font-size: 6.5px;
                    font-weight: 900;
                    color: {{ $roleColor }};
                    text-transform: uppercase;
                    letter-spacing: .07em;
                    margin-bottom: 5px;
                ">{{ $roleLabel }}</div>

                <div style="font-size: 11px; font-weight: 900; color: #0f172a; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $user->name }}</div>
                <div style="font-size: 8px; color: #64748b; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $user->email }}</div>
                <div style="font-size: 8px; color: #374151; margin-bottom: 2px;">
                    <span style="font-weight: 900; color: {{ $roleColor }};">{{ $extraLabel }} :</span> {{ $extraValue }}
                </div>
                <div style="font-size: 7px; color: #94a3b8;">Émise le {{ now()->format('d/m/Y') }}</div>
                <div style="font-size: 6px; color: #cbd5e1; font-family: monospace; margin-top: 2px;">{{ substr($user->id_card_token ?? '', 0, 22) }}…</div>
            </div>

            <!-- QR Code -->
            <div style="text-align: center; flex-shrink: 0; width: 68px;">
                @if(!empty($qrSvgHtml))
                    <div style="width:64px;height:64px;overflow:hidden;">
                        {!! $qrSvgHtml !!}
                    </div>
                @else
                    <div style="width:64px;height:64px;background:#f1f5f9;border:1px solid #e2e8f0;border-radius:6px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-qr-code" style="font-size:1.8rem;color:#94a3b8;"></i>
                    </div>
                @endif
                <div style="font-size: 6.5px; color: #94a3b8; margin-top: 4px; line-height: 1.3;">Scanner pour<br>se connecter</div>
            </div>
        </div>
    </div>

    <!-- Pied de carte -->
    <div style="
        position: absolute; bottom: 0; left: 72px; right: 0;
        height: 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex; align-items: center; justify-content: space-between;
        padding: 0 12px;
    ">
        <span style="font-size: 6.5px; color: #94a3b8;">UPF Portal · Carte officielle</span>
        <span style="font-size: 6.5px; color: #94a3b8;">Confidentiel</span>
    </div>
</div>
