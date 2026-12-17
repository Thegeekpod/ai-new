@extends('admin.layouts.app')

@section('title', 'Git Sync')
@section('page_title', 'Git Sync & Push')
@section('page_subtitle', 'Review modified pages and commit or push changes directly to GitHub')

@section('content')
  @if(! $status['is_repo'])
    <div class="alert alert-danger" role="alert">
      This project directory is not initialized as a Git repository.
    </div>
  @else
    {{-- Repository Summary Cards --}}
    <div class="row g-3 mb-4">
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <div class="small text-muted mb-1">Current Branch</div>
            <div class="h5 fw-bold mb-0 font-monospace">{{ $status['branch'] }}</div>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <div class="small text-muted mb-1">Pending Changes</div>
            <div class="h5 fw-bold mb-0">{{ count($status['changes']) }} {{ Str::plural('file', count($status['changes'])) }}</div>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <div class="small text-muted mb-1">Sync Status</div>
            <div class="h6 fw-semibold mb-0">
              @if($status['ahead'] > 0)
                <span class="badge text-bg-primary">{{ $status['ahead'] }} ahead</span>
              @endif
              @if($status['behind'] > 0)
                <span class="badge text-bg-warning">{{ $status['behind'] }} behind</span>
              @endif
              @if($status['ahead'] === 0 && $status['behind'] === 0)
                <span class="badge text-bg-success">Up to date with origin</span>
              @endif
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <div class="small text-muted mb-1">Remote Origin</div>
            <div class="small fw-medium font-monospace text-truncate" title="{{ $status['remote'] }}">
              {{ $status['remote'] }}
            </div>
          </div>
        </div>
      </div>
    </div>

    @if(session('git_output'))
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
          <span class="small fw-semibold">Git Command Output</span>
        </div>
        <div class="card-body bg-dark text-light rounded-bottom">
          <pre class="mb-0 small font-monospace">{{ session('git_output') }}</pre>
        </div>
      </div>
    @endif

    <div class="row g-4">
      {{-- Left Column: GitHub Token, Commit & Push Form --}}
      <div class="col-12 col-lg-5">
        {{-- GitHub Token & Connection Card --}}
        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-semibold mb-0">GitHub Token &amp; Connection</h2>
            @if($hasToken)
              <span class="badge text-bg-success">Token Saved (Encrypted)</span>
            @else
              <span class="badge text-bg-secondary">No DB Token</span>
            @endif
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route('admin.git.token') }}">
              @csrf

              <div class="mb-3">
                <label for="git_remote_url" class="form-label fw-medium">Repository HTTPS URL</label>
                <input
                  type="url"
                  id="git_remote_url"
                  name="git_remote_url"
                  value="{{ old('git_remote_url', str_starts_with($remoteUrl, 'http') ? $remoteUrl : '') }}"
                  class="form-control font-monospace @error('git_remote_url') is-invalid @enderror"
                  placeholder="https://github.com/username/repo.git"
                >
                @error('git_remote_url')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">Leave blank to keep current origin (<code>{{ $status['remote'] }}</code>).</div>
              </div>

              <div class="mb-3">
                <label for="git_token" class="form-label fw-medium">GitHub Personal Access Token (PAT)</label>
                <input
                  type="password"
                  id="git_token"
                  name="git_token"
                  autocomplete="new-password"
                  class="form-control font-monospace @error('git_token') is-invalid @enderror"
                  placeholder="{{ $hasToken ? '•••••••••••••••••••• (leave blank to keep current)' : 'github_pat_...' }}"
                >
                @error('git_token')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">
                  Stored encrypted in the database (<code>site_settings</code>). Requires <strong>Contents: Read and write</strong>.
                </div>
              </div>

              @if($hasToken)
                <div class="form-check mb-3">
                  <input class="form-check-input" type="checkbox" value="1" id="clear_token" name="clear_token">
                  <label class="form-check-label small text-danger" for="clear_token">
                    Remove saved token from database
                  </label>
                </div>
              @endif

              <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                  Save Token
                </button>
                <button type="submit" form="git-test-form" class="btn btn-outline-success">
                  Test Connection
                </button>
              </div>
            </form>

            <form id="git-test-form" method="POST" action="{{ route('admin.git.test') }}">
              @csrf
            </form>
          </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
          <div class="card-header bg-white py-3">
            <h2 class="h6 fw-semibold mb-0">Commit &amp; Push Changes</h2>
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route('admin.git.push') }}">
              @csrf

              <div class="mb-3">
                <label for="commit_message" class="form-label fw-medium">Commit Message</label>
                <input
                  type="text"
                  id="commit_message"
                  name="commit_message"
                  value="{{ old('commit_message', 'Update pages and site configuration via Admin CMS') }}"
                  maxlength="200"
                  required
                  class="form-control @error('commit_message') is-invalid @enderror"
                  placeholder="Describe your changes..."
                >
                @error('commit_message')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div class="form-text">
                  Stages all changes (<code>git add -A</code>), creates a commit, and pushes to <code>origin/{{ $status['branch'] }}</code>.
                </div>
              </div>

              <div class="d-grid gap-2">
                <button type="submit" name="action" value="commit_push" class="btn btn-primary">
                  Commit &amp; Push to GitHub
                </button>
                <button type="submit" name="action" value="commit_only" class="btn btn-outline-secondary">
                  Commit Locally Only
                </button>
              </div>
            </form>

            <hr class="my-4">

            <div class="d-flex align-items-center justify-content-between gap-2">
              <div>
                <div class="fw-medium small">Pull from Remote</div>
                <div class="text-muted small">Fetch and merge latest changes from <code>origin/{{ $status['branch'] }}</code></div>
              </div>
              <form method="POST" action="{{ route('admin.git.pull') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-primary">
                  Git Pull
                </button>
              </form>
            </div>
          </div>
        </div>

        {{-- Recent Commits --}}
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-white py-3">
            <h2 class="h6 fw-semibold mb-0">Recent Commits</h2>
          </div>
          <div class="list-group list-group-flush">
            @forelse($status['recent_commits'] as $commit)
              <div class="list-group-item">
                <div class="d-flex justify-content-between align-items-start gap-2">
                  <div class="fw-medium small">{{ $commit['message'] }}</div>
                  <span class="badge text-bg-light border font-monospace">{{ $commit['hash'] }}</span>
                </div>
                <div class="text-muted small mt-1">
                  {{ $commit['author'] }} &middot; {{ $commit['time'] }}
                </div>
              </div>
            @empty
              <div class="list-group-item text-muted small">No commits found.</div>
            @endforelse
          </div>
        </div>
      </div>

      {{-- Right Column: Changed Files Table --}}
      <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm">
          <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-semibold mb-0">Working Tree Changes</h2>
            <a href="{{ route('admin.git.index') }}" class="btn btn-sm btn-outline-secondary">Refresh</a>
          </div>
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Status</th>
                  <th>File Path</th>
                </tr>
              </thead>
              <tbody>
                @forelse($status['changes'] as $change)
                  <tr>
                    <td>
                      <span class="badge {{ $change['badge'] }}">{{ $change['label'] }}</span>
                    </td>
                    <td class="font-monospace small">{{ $change['path'] }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="2" class="text-center text-muted py-5">
                      Working tree is clean. No uncommitted changes.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  @endif
@endsection
