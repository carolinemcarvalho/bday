<div class="card shadow-sm sticky-top" style="top: 20px;">
    <div class="card-header py-2 d-flex justify-content-between align-items-center">
        <strong class="small">Pré-visualização</strong>
        <span class="badge badge-light border">Tempo real</span>
    </div>
    <div class="card-body d-flex justify-content-center bg-light p-3">
        <div id="preview-card"
             class="d-flex flex-column justify-content-between rounded shadow-sm"
             style="width: 340px; height: 397px; padding: 17px 42px; background-color: rgb(0, 90, 155); background-size: cover; background-position: center; background-repeat: no-repeat; overflow: hidden; color: {{ $template->cor ?? '#FFFFFF' }}; {{ !empty($template->fundo) ? "background-image: url('" . asset('storage/imagens/' . $template->fundo) . "');" : '' }}">

            {{-- Área do Logo no Topo --}}
            <div id="preview-logo-top-wrapper"
                 class="{{ (!empty($template->logo) && str_starts_with($template->logo_posicao ?? 'top-left', 'top')) ? '' : 'd-none' }}"
                 style="text-align: {{ explode('-', $template->logo_posicao ?? 'top-left')[1] ?? 'left' }};">
                <img id="preview-logo-top"
                     src="{{ !empty($template->logo) ? asset('storage/imagens/' . $template->logo) : '' }}"
                     alt="Logo"
                     style="max-height: 40px; max-width: 105px;">
            </div>

            {{-- Área do Texto --}}
            @php
                $vMap = ['top' => 'mb-auto', 'middle' => 'my-auto', 'bottom' => 'mt-auto'];
                $vClass = $vMap[$template->texto_posicao_vertical ?? 'middle'] ?? 'my-auto';
            @endphp
            <div id="preview-text-wrapper"
                 class="{{ $vClass }}"
                 style="text-align: {{ $template->texto_alinhamento ?? 'left' }}; font-size: 9pt; line-height: 1.4;">
                <h6 id="preview-para" class="font-weight-bold mb-2" style="font-size: 10.5pt;">{{ $template->para ?? 'Destinatário' }}</h6>
                <p id="preview-corpo" class="mb-0">{!! !empty($template->corpo) ? nl2br(e($template->corpo)) : 'O texto da mensagem aparecerá aqui...' !!}</p>
            </div>

            {{-- Área do Logo na Base --}}
            <div id="preview-logo-bottom-wrapper"
                 class="{{ (!empty($template->logo) && str_starts_with($template->logo_posicao ?? 'top-left', 'bottom')) ? '' : 'd-none' }}"
                 style="text-align: {{ explode('-', $template->logo_posicao ?? 'top-left')[1] ?? 'left' }};">
                <img id="preview-logo-bottom"
                     src="{{ !empty($template->logo) ? asset('storage/imagens/' . $template->logo) : '' }}"
                     alt="Logo"
                     style="max-height: 40px; max-width: 105px;">
            </div>
        </div>
    </div>
</div>

@section('javascripts_bottom')
    @parent
    <script>
        $(function() {
            function atualizarPreview() {
                const para = $('#para').val() || 'Destinatário';
                const corpo = $('#corpo').val() || 'O texto da mensagem aparecerá aqui...';
                const cor = $('#cor').val() || '#FFFFFF';
                const hAlign = $('#texto_alinhamento').val() || 'left';
                const vAlign = $('#texto_posicao_vertical').val() || 'middle';
                const logoPos = $('#logo_posicao').val() || 'top-left';
                const removerLogo = $('#remover_logo').is(':checked');

                $('#preview-para').text(para);
                $('#preview-corpo').html($('<div>').text(corpo).html().replace(/\n/g, '<br>'));
                $('#preview-card').css('color', cor);

                const vClasses = { top: 'mb-auto', middle: 'my-auto', bottom: 'mt-auto' };
                $('#preview-text-wrapper')
                    .removeClass('mb-auto my-auto mt-auto')
                    .addClass(vClasses[vAlign])
                    .css('text-align', hAlign);

                const [logoV, logoH] = logoPos.split('-');
                const logoSrc = $('#preview-logo-top').attr('src');

                $('#preview-logo-top-wrapper, #preview-logo-bottom-wrapper').addClass('d-none');

                if (logoSrc && !removerLogo) {
                    const targetWrapper = logoV === 'bottom' ? '#preview-logo-bottom-wrapper' : '#preview-logo-top-wrapper';
                    $(targetWrapper).removeClass('d-none').css('text-align', logoH);
                }
            }

            $('#para, #corpo, #cor, #texto_alinhamento, #texto_posicao_vertical, #logo_posicao, #remover_logo')
                .on('input change keyup', atualizarPreview);

            $('#fundo').on('change', function(e) {
                if (FileReader && e.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        $('#preview-card').css('background-image', `url('${event.target.result}')`);
                    };
                    reader.readAsDataURL(e.target.files[0]);
                }
            });

            $('#logo').on('change', function(e) {
                if (FileReader && e.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        $('#preview-logo-top, #preview-logo-bottom').attr('src', event.target.result);
                        $('#remover_logo').prop('checked', false);
                        atualizarPreview();
                    };
                    reader.readAsDataURL(e.target.files[0]);
                }
            });

            atualizarPreview();
        });
    </script>
@endsection