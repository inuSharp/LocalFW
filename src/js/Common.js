function getValueById(id) {
  return document.getElementById(id).value;
}
function getCheckedById(id) {
  return document.getElementById(id).checked;
}
function getHtmlById(id) {
  return document.getElementById(id).innerHTML;
}
function setValueById(id, value) {
  document.getElementById(id).value = value;
}
function setWidthById(id, value) {
  document.getElementById(id).style.width = value;
}
function setHtmlById(id, text) {
  document.getElementById(id).innerHTML = text;
}
function setSrcById(id, src) {
  document.getElementById(id).src = src;
}
function showById(id, display = 'block') {
  document.getElementById(id).style.display = display;
}
function hideById(id) {
  document.getElementById(id).style.display = 'none';
}
function focusById(id) {
  document.getElementById(id).focus();
}
