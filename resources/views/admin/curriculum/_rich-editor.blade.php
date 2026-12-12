@include('lessons.partials.rich-styles')
<style>
.kb-editor .kb-textarea{min-height:115px}.kb-rich-toolbar{display:flex;gap:5px;flex-wrap:wrap;padding:10px;background:#eef2ff;border-bottom:1px solid #dbe3f0}.kb-rich-toolbar button{border:1px solid #d6ddec;background:white;border-radius:8px;padding:7px 12px;font-weight:700;font-size:13px;min-height:36px}.kb-rich-toolbar button:hover,.kb-rich-toolbar button:focus-visible{background:#e0e7ff;outline:2px solid #818cf8}.kb-rich-editor{min-height:300px;padding:20px;outline:none}.kb-rich-editor:focus{box-shadow:inset 0 0 0 2px #818cf8}.kb-rich-shell{border:1px solid #cbd5e1;border-radius:14px;overflow:hidden;background:white}.kb-rich-shell[hidden],#kb-plain-panel[hidden]{display:none!important}.kb-rich-preview{min-height:260px;padding:24px;background:#fffefa;border:1px solid #e2e8f0;border-radius:12px;margin-top:12px}
</style>
@php
    $richMode = (bool) old('rich_mode', $lesson->rich_content !== null);
    $initialRich = \App\Support\LessonHtml::clean(old('rich_content', $lesson->rich_content));
@endphp
<div class="wide" id="kb-rich-wrapper">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-2"><div><h3 class="text-lg font-black">Lesson content editor</h3><p class="text-sm text-slate-500">Classic mode preserves existing vocabulary tables and reading furigana. Rich mode enables visual formatting.</p></div>
    <label class="text-sm font-bold"><input id="kb-rich-mode-value" type="hidden" name="rich_mode" value="{{ $richMode ? 1 : 0 }}"><input id="kb-rich-mode" type="checkbox" disabled @checked($richMode)> Rich text mode</label></div>
    <div id="kb-plain-panel" @if($richMode) hidden @endif><textarea id="kb-plain-content" class="kb-textarea" style="min-height:300px" name="content">{{ old('content',$lesson->content) }}</textarea></div>
    <div id="kb-rich-panel" class="kb-rich-shell" @unless($richMode) hidden @endunless>
        <div class="kb-rich-toolbar" role="toolbar" aria-label="Lesson formatting">
            <button type="button" data-command="bold" aria-label="Bold">B</button><button type="button" data-command="italic" aria-label="Italic"><i>I</i></button><button type="button" data-command="underline" aria-label="Underline"><u>U</u></button>
            <button type="button" data-command="formatBlock" data-value="h2">Heading</button><button type="button" data-command="formatBlock" data-value="h3">Subheading</button><button type="button" data-command="formatBlock" data-value="p">Paragraph</button>
            <button type="button" data-command="insertUnorderedList">• List</button><button type="button" data-command="insertOrderedList">1. List</button><button type="button" data-command="formatBlock" data-value="blockquote">Quote</button><button type="button" data-command="table">Table</button><button type="button" data-command="link">Link</button><button type="button" data-command="undo">Undo</button><button type="button" data-command="redo">Redo</button><button type="button" data-command="removeFormat">Clear format</button>
        </div>
        <div id="kb-rich-area" class="kb-rich-content kb-rich-editor" contenteditable="true" role="textbox" aria-label="Formatted lesson content" aria-multiline="true" spellcheck="false">{!! $initialRich !!}</div>
    </div>
    <textarea hidden id="kb-rich-value" name="rich_content">{{ $initialRich }}</textarea>
    <p class="text-xs text-slate-500 mt-2">Paste text safely. Use the materials panel below to attach images, audio and PDFs. Only HTTPS links are allowed. Formatting is sanitized on save.</p>
    <div class="mt-3 flex flex-wrap gap-3 items-center"><button type="button" id="kb-preview-toggle" class="kb-btn kb-soft">Toggle formatted preview</button><span id="kb-word-count" class="text-sm text-slate-500" aria-live="polite"></span></div>
    <div id="kb-rich-preview" class="kb-rich-content kb-rich-preview" hidden></div>
    <noscript><p class="text-red-700">Enable JavaScript before editing rich text.</p></noscript>
</div>
<script>
(() => {
 const mode=document.getElementById('kb-rich-mode'), plain=document.getElementById('kb-plain-content'), plainPanel=document.getElementById('kb-plain-panel'), panel=document.getElementById('kb-rich-panel'), editor=document.getElementById('kb-rich-area'), value=document.getElementById('kb-rich-value'), preview=document.getElementById('kb-rich-preview'), count=document.getElementById('kb-word-count'), form=editor.closest('form');
 let initialized=mode.checked, selection=null;
 mode.disabled=false;
 function remember(){ const s=window.getSelection(); if(s && s.rangeCount && editor.contains(s.anchorNode) && editor.contains(s.focusNode)) selection=s.getRangeAt(0).cloneRange(); }
 function focusEditor(){editor.focus();if(selection){const s=window.getSelection();s.removeAllRanges();s.addRange(selection);}}
 function sync(){document.getElementById('kb-rich-mode-value').value=mode.checked?'1':'0';value.value=editor.innerHTML;const text=mode.checked?editor.innerText:plain.value;count.textContent=Array.from(text.trim()).length+' characters';if(!preview.hidden){preview.replaceChildren();if(mode.checked){for(const node of editor.childNodes)preview.append(node.cloneNode(true));}else{preview.textContent=plain.value;preview.style.whiteSpace='pre-wrap';}}}
 function initFromPlain(){editor.replaceChildren();for(const line of plain.value.split(/\r?\n/)){const el=document.createElement('p');el.textContent=line;if(!line)el.append(document.createElement('br'));editor.append(el);}initialized=true;}
 mode.addEventListener('change',()=>{if(mode.checked&&!initialized)initFromPlain();if(!mode.checked&&initialized){if(!confirm('Switch to classic plain text? Rich formatting will be removed when saved.')){mode.checked=true;return;}plain.value=editor.innerText;initialized=false;selection=null;}plainPanel.hidden=mode.checked;panel.hidden=!mode.checked;sync();});
 document.addEventListener('selectionchange',remember);editor.addEventListener('input',sync);plain.addEventListener('input',sync);
 editor.addEventListener('paste',e=>{e.preventDefault();document.execCommand('insertText',false,e.clipboardData.getData('text/plain'));sync();});
 editor.addEventListener('drop',e=>e.preventDefault());
 panel.querySelectorAll('[data-command]').forEach(button=>{button.addEventListener('mousedown',e=>e.preventDefault());button.addEventListener('click',()=>{focusEditor();const cmd=button.dataset.command;let arg=button.dataset.value||null;
 if(cmd==='table'){document.execCommand('insertHTML',false,'<table><tbody><tr><th>Japanese</th><th>Reading</th><th>Meaning</th></tr><tr><td>日本語</td><td>にほんご</td><td>Japanese</td></tr><tr><td>...</td><td>...</td><td>...</td></tr></tbody></table><p><br></p>');}
 else if(cmd==='link'){const url=prompt('Enter an HTTPS link');if(!url)return;try{const parsed=new URL(url);if(parsed.protocol!=='https:'||parsed.username||parsed.password)throw Error();}catch(e){alert('Enter a valid HTTPS URL.');return;}focusEditor();document.execCommand('createLink',false,url);}
 else { document.execCommand('styleWithCSS',false,false); document.execCommand(cmd,false,arg); }remember();sync();});});
 document.getElementById('kb-preview-toggle').addEventListener('click',()=>{preview.hidden=!preview.hidden;preview.style.whiteSpace=mode.checked?'normal':'pre-wrap';sync();});
 form.querySelectorAll('[data-kb-save-status]').forEach(btn=>btn.addEventListener('click',()=>form.elements.status.value=btn.dataset.kbSaveStatus));
 form.addEventListener('submit',sync);sync();
})();
</script>
