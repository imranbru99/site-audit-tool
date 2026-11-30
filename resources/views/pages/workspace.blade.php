@extends('layouts.app')

@section('title', 'Site Audit Tool Workspace')
@section('meta_description', 'Site Audit Tool with a clearer visual workflow — from first input to export — plus a premium admin overview.')

@section('content')
<section class="section">
    <div class="wrap">
        <h2>Site Audit Tool — visual workspace</h2>
        <p class="lede">Run Site Audit Tool on a calm visual stage — upload or enter inputs, preview results, export cleanly — while ops track usage in Filament.</p>
        
<div class="tool-shell" x-data="toolWorkspace()" x-init="boot()">
    <div class="tool-rail">
        <ol><li class="tool-step" data-step="1"><span>1</span>Add your Site Audit Tool inputs</li><li class="tool-step" data-step="2"><span>2</span>Preview on the visual stage</li><li class="tool-step" data-step="3"><span>3</span>Tune presets</li><li class="tool-step" data-step="4"><span>4</span>Export or share</li></ol>
        <div class="tool-meta">
            <div><span>Status</span><strong x-text="status">Idle</strong></div>
            <div><span>Preset</span><strong x-text="preset">Balanced</strong></div>
        </div>
    </div>
    <div class="tool-stage">
        <header class="tool-stage-head">
            <h3>Site Audit Tool</h3>
            <p>Visual workspace — preview state before you export.</p>
        </header>
        
        <label class="full">Target URL / host<input type="url" x-model="url" placeholder="https://example.com"></label>
        <div class="result-card" x-show="status==='Done'"><strong x-text="result"></strong><span>Site Audit Tool snapshot (demo)</span></div>
        
        <div class="tool-actions">
            <button type="button" class="btn btn-ghost" x-on:click="preset = ['Balanced','Fast','Quality'][Math.floor(Math.random()*3)]">Cycle preset</button>
            <button type="button" class="btn btn-primary" x-on:click="runTool()">Run Site Audit Tool</button>
        </div>
        <p class="tool-note">Demo UI for portfolio & local install. Wire queue workers / APIs for production processing.</p>
    </div>
</div>

    </div>
</section>
@endsection
