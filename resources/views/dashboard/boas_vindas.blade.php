<div class="modal fade" id="boas-vindas" tabindex="-1" aria-labelledby="boas-vindas-titulo" data-abrir>
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-body p-0">
                <div class="position-relative bg-primary bg-gradient text-white text-center px-4 py-4">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    <i class="bi bi-box-seam d-inline-block bg-white text-primary rounded-4 shadow p-3 fs-1 lh-1 mb-3" aria-hidden="true"></i>
                    <h4 class="fw-bold mb-1" id="boas-vindas-titulo">Olá, <span class="text-capitalize">{{ Str::before(Auth::user()->name, ' ') }}</span>!</h4>
                    <p class="mb-0">Seu estoque organizado em três passos</p>
                </div>

                <div class="p-4">
                    <div class="row row-cols-3 g-2 text-center mb-4">
                        <div class="col">
                            <i class="bi bi-boxes d-inline-block bg-primary-subtle text-primary rounded-circle p-3 fs-4 lh-1 mb-2" aria-hidden="true"></i>
                            <h6 class="fw-bold mb-1">Cadastre</h6>
                            <small class="text-body-secondary">seus produtos</small>
                        </div>
                        <div class="col">
                            <i class="bi bi-arrow-left-right d-inline-block bg-success-subtle text-success rounded-circle p-3 fs-4 lh-1 mb-2" aria-hidden="true"></i>
                            <h6 class="fw-bold mb-1">Registre</h6>
                            <small class="text-body-secondary">entradas e saídas</small>
                        </div>
                        <div class="col">
                            <i class="bi bi-bell d-inline-block bg-warning-subtle text-warning-emphasis rounded-circle p-3 fs-4 lh-1 mb-2" aria-hidden="true"></i>
                            <h6 class="fw-bold mb-1">Acompanhe</h6>
                            <small class="text-body-secondary">o que está acabando</small>
                        </div>
                    </div>

                    <div class="bg-body-tertiary rounded-3 p-3 mb-3">
                        <h6 class="fw-bold"><i class="bi bi-mortarboard text-primary me-2" aria-hidden="true"></i>Este é um projeto acadêmico</h6>
                        <ul class="list-unstyled small text-body-secondary d-grid gap-2 mb-0">
                            <li class="d-flex gap-2">
                                <i class="bi bi-check-circle text-success" aria-hidden="true"></i>
                                <span>Seus dados são usados somente para fins acadêmicos, na Atividade Extensionista II da UNINTER.</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="bi bi-journal-text text-primary" aria-hidden="true"></i>
                                <span>Seu nome, as telas que você abre e a data de cada acesso ficam registrados e podem aparecer no relatório do trabalho.</span>
                            </li>
                            <li class="d-flex gap-2">
                                <i class="bi bi-trash text-danger" aria-hidden="true"></i>
                                <span>Você pode excluir sua conta e seus dados quando quiser, em Meu perfil.</span>
                            </li>
                        </ul>
                    </div>

                    @if (config('app.linkedin_url'))
                        <div class="d-flex align-items-center gap-3 border rounded-3 p-3 mb-3">
                            <i class="bi bi-linkedin text-primary fs-2 lh-1" aria-hidden="true"></i>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-0">Gostou do projeto?</h6>
                                <small class="text-body-secondary">Deixe uma curtida e um comentário no LinkedIn.</small>
                            </div>
                            <a href="{{ config('app.linkedin_url') }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm" aria-label="Abrir a publicação no LinkedIn em outra aba">Abrir</a>
                        </div>
                    @endif

                    <div class="d-grid gap-1">
                        <a href="{{ route('produtos') }}" class="btn btn-primary fw-semibold py-2">Cadastrar meu primeiro produto<i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></a>
                        <x-button color="link" class="text-body-secondary text-decoration-none" data-bs-dismiss="modal">Explorar primeiro</x-button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
