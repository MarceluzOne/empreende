{{--
  Currículo do candidato, somente leitura, para a empresa.
  Usado em candidato/show (quem se candidatou) e no modal do banco de talentos.
  Recebe: $jobSeeker e $waMessage (texto já pronto para o WhatsApp).
  CSS em partials/resume-styles. Nunca exibir o CPF aqui.
--}}
  {{-- Hero --}}
  <div class="profile-hero">
    <div class="profile-avatar"><i class="fas fa-user-tie"></i></div>
    <div class="profile-info">
      <div class="profile-name">{{ $jobSeeker->name }}</div>
      <div class="profile-role">{{ $jobSeeker->job_function ?? 'Cargo não informado' }}</div>
      <div class="profile-meta">
        @if($jobSeeker->city)
          <span class="profile-meta-item"><i class="fas fa-map-marker-alt"></i> {{ $jobSeeker->city }}{{ $jobSeeker->state ? ', '.$jobSeeker->state : '' }}</span>
        @endif
        @if($jobSeeker->interest_area)
          <span class="profile-meta-item"><i class="fas fa-tag"></i> {{ $jobSeeker->interest_area }}</span>
        @endif
        @if($jobSeeker->experience)
          <span class="profile-meta-item"><i class="fas fa-briefcase"></i> {{ $jobSeeker->experience }}</span>
        @endif
        <span class="status-pill {{ $jobSeeker->status === 'active' ? 'status-active' : 'status-inactive' }}">
          <i class="fas fa-circle" style="font-size:7px"></i> {{ $jobSeeker->status_label }}
        </span>
      </div>
    </div>
  </div>

  {{-- Resumo profissional --}}
  @if($jobSeeker->summary)
    <div class="section-card">
      <div class="section-label"><i class="fas fa-align-left"></i> Resumo profissional</div>
      <p class="summary-text">{{ $jobSeeker->summary }}</p>
    </div>
  @endif

  {{-- Contato --}}
  @if($jobSeeker->email || $jobSeeker->phone || $jobSeeker->linkedin_url || $jobSeeker->github_url)
    <div class="section-card">
      <div class="section-label"><i class="fas fa-address-book"></i> Contato</div>
      <div class="contact-grid">
        @if($jobSeeker->email)
          <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
            <span class="contact-text">{{ $jobSeeker->email }}</span>
          </div>
        @endif
        @if($jobSeeker->phone)
          @php
            $phoneDigits = preg_replace('/\D/', '', $jobSeeker->phone);
            if (strlen($phoneDigits) <= 11) { $phoneDigits = '55' . $phoneDigits; }
            $waUrl = 'https://wa.me/' . $phoneDigits . '?text=' . rawurlencode($waMessage ?? '');
          @endphp
          <div class="contact-item">
            <div class="contact-icon" style="background:#dcfce7;color:#166534"><i class="fab fa-whatsapp"></i></div>
            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="contact-link" title="Abrir WhatsApp">
              {{ $jobSeeker->formatted_phone ?? $jobSeeker->phone }}
            </a>
          </div>
        @endif
        @if($jobSeeker->linkedin_url)
          <div class="contact-item">
            <div class="contact-icon"><i class="fab fa-linkedin-in"></i></div>
            <a href="{{ $jobSeeker->linkedin_url }}" target="_blank" rel="noopener" class="contact-link">LinkedIn</a>
          </div>
        @endif
        @if($jobSeeker->github_url)
          <div class="contact-item">
            <div class="contact-icon"><i class="fab fa-github"></i></div>
            <a href="{{ $jobSeeker->github_url }}" target="_blank" rel="noopener" class="contact-link">GitHub</a>
          </div>
        @endif
      </div>
    </div>
  @endif

  {{-- Habilidades --}}
  @if($jobSeeker->skills)
    <div class="section-card">
      <div class="section-label"><i class="fas fa-star"></i> Habilidades</div>
      <div class="tags">
        @foreach(array_filter(array_map('trim', explode(',', $jobSeeker->skills))) as $skill)
          <span class="tag"><i class="fas fa-check"></i> {{ $skill }}</span>
        @endforeach
      </div>
    </div>
  @endif

  {{-- Experiências profissionais --}}
  @if(!empty($jobSeeker->experiences))
    <div class="section-card">
      <div class="section-label"><i class="fas fa-briefcase"></i> Experiências profissionais</div>
      <div class="timeline">
        @foreach($jobSeeker->experiences as $exp)
          <div class="timeline-item">
            <div class="timeline-title">
              {{ $exp['position'] ?? ($exp['cargo'] ?? '') }}
              @if(!empty($exp['company']) || !empty($exp['empresa']))
                <span style="font-weight:400;color:var(--muted)"> — {{ $exp['company'] ?? $exp['empresa'] }}</span>
              @endif
            </div>
            @if(!empty($exp['period']) || !empty($exp['periodo']))
              <div class="timeline-sub">{{ $exp['period'] ?? $exp['periodo'] }}</div>
            @endif
            @if(!empty($exp['description']) || !empty($exp['descricao']))
              <div style="font-size:13px;color:var(--ink-soft);margin-top:6px;line-height:1.6">{{ $exp['description'] ?? $exp['descricao'] }}</div>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  @endif

  {{-- Formação --}}
  @if(!empty($jobSeeker->education))
    <div class="section-card">
      <div class="section-label"><i class="fas fa-graduation-cap"></i> Formação</div>
      <div class="timeline">
        @foreach($jobSeeker->education as $edu)
          <div class="timeline-item">
            <div class="timeline-title">
              {{ $edu['course'] ?? ($edu['curso'] ?? '') }}
              @if(!empty($edu['institution']) || !empty($edu['instituicao']))
                <span style="font-weight:400;color:var(--muted)"> — {{ $edu['institution'] ?? $edu['instituicao'] }}</span>
              @endif
            </div>
            @if(!empty($edu['period']) || !empty($edu['periodo']))
              <div class="timeline-sub">{{ $edu['period'] ?? $edu['periodo'] }}</div>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  @endif

  {{-- Idiomas --}}
  @if(!empty($jobSeeker->languages))
    <div class="section-card">
      <div class="section-label"><i class="fas fa-language"></i> Idiomas</div>
      <div class="simple-list">
        @foreach($jobSeeker->languages as $lang)
          <div class="simple-item">
            {{ $lang['language'] ?? ($lang['idioma'] ?? $lang) }}
            @if(!empty($lang['level']) || !empty($lang['nivel']))
              <span style="color:var(--muted);font-size:13px"> — {{ $lang['level'] ?? $lang['nivel'] }}</span>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  @endif

  {{-- Certificações --}}
  @if(!empty($jobSeeker->certifications))
    <div class="section-card">
      <div class="section-label"><i class="fas fa-certificate"></i> Certificações</div>
      <div class="simple-list">
        @foreach($jobSeeker->certifications as $cert)
          <div class="simple-item">
            {{ $cert['name'] ?? ($cert['nome'] ?? $cert) }}
            @if(!empty($cert['issuer']) || !empty($cert['emissor']))
              <span style="color:var(--muted);font-size:13px"> — {{ $cert['issuer'] ?? $cert['emissor'] }}</span>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  @endif
