class Util {
  static copyToClipBoad(copyText, event = null) {
    copyText = Util.replaceAll(copyText, '&lt;', '<');
    copyText = Util.replaceAll(copyText, '&gt;', '>');
    copyText = Util.replaceAll(copyText, '&amp;', '&');
    copyText = Util.replaceAll(copyText, '<br>', '\n');
    copyText = Util.replaceAll(copyText, '@```', '```');
  
    const textarea = document.createElement("textarea");
    textarea.textContent = copyText;
    document.body.appendChild(textarea);
    textarea.select();
    document.execCommand("copy");
    document.body.removeChild(textarea);
    if (!event) {
      return;
    }
    event();
  }
  static preCopySetting(){
    window.setTimeout(() => {
      const pres = document.getElementsByTagName("pre");
      for (let i = 0; i < pres.length; i++) {
        pres[i].onclick = null;
      }
      for (let i = 0; i < pres.length; i++) {
        pres[i].onclick = () => { 
          Util.copyToClipBoad(pres[i].innerText.trim(), function () {
            document.getElementById('message').innerHTML = 'copied!';
            document.getElementById('message').style.display = 'inline-block';
            window.setTimeout(() => {
              document.getElementById('message').innerHTML = '';
              document.getElementById('message').style.display = 'none';
            }, 2000);
          });
        }
      }
    }, 500);
  }
  static replaceAll(str, beforeStr, afterStr){
    let reg = new RegExp(beforeStr, "g");
    return str.replace(reg, afterStr);
  }

  static createRadioButtonsHTML(names, radioName, onChangeHandler, filterText = '') {
    let html = '';
    for (const name of names) {
      if (filterText) {
        if (name.includes(filterText)) {
          html += `<label><input name="${radioName}" type="radio" value="${name}" onchange="${onChangeHandler}"> ${name}</label><br>`;
        }
      } else {
        html += `<label><input name="${radioName}" type="radio" value="${name}" onchange="${onChangeHandler}"> ${name}</label><br>`;
      }
    }
    return html;
  }

  static createButtonsHTML(names, onClickHandler) {
    let html = '';
    let eventText = '';
    for (const name of names) {
      eventText = `${onClickHandler}('${name}')`;
      html += `<button class="link-button" onclick="${eventText}"> ${name}</button><br>`;
    }
    return html;
  }

  static getRadioValue(elmName) {
    const elms = document.getElementsByName(elmName);
    for (const elm of elms) {
      if (elm.checked) {
        return elm.value;
      }
    }

    return '';
  }
}
