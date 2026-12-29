
const WEB_ROOT = '@WEB_ROOT@'; // mainで設定

class App {

  static async start() {
    const topFolder = location.pathname.split('/')[1] || 'top';
    const pageClass = App.findClass(topFolder.charAt(0).toUpperCase() + topFolder.slice(1));
    // /app で自分自身を呼び続けないよう App は除外する
    if (pageClass && pageClass !== App && typeof pageClass.start === 'function') {
      await pageClass.start();
    }
  }

  static findClass(className) {
    // URL由来の文字列をコードとして評価するため、英数字と_以外を含むものは対象外にする
    if (!/^[A-Z][A-Za-z0-9_]*$/.test(className)) {
      return null;
    }
    // classで宣言したクラスはwindow[className]では取得できない
    return new Function(`return typeof ${className} !== 'undefined' ? ${className} : null;`)();
  }

}
