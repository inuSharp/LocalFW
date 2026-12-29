class Api {
  static buildQuery(params = {}) {
    const query = new URLSearchParams(params).toString();
    return query ? `?${query}` : '';
  }

  static async handleResponse(response) {
    const text = await response.text();

    if (response.ok && !text) {
      return '';
    }

    const data = JSON.parse(text); // response.json()でオブジェクト化した値が取得できるがresponseが空だとエラーになるのでtext()で取得してから変換する

    if (!response.ok) {
      const error = {
        status: response.status,
        body: data
      };
      console.log(error);

      // 401 Unauthorized 対応
      if (response.status === 401 && typeof App !== 'undefined' && typeof App.showPage === 'function') {
        App.showPage('/');
        return null;
      }
      throw error;
    }
    return data;
  }

  static async get(url, params = {}) {
    const queryString = this.buildQuery(params);
    const response = await fetch(WEB_ROOT + url + queryString);
    return this.handleResponse(response);
  }

  static async post(url, payload = {}) {
    const response = await fetch(WEB_ROOT + url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(payload)
    });
    return this.handleResponse(response);
  }

  static async put(url, payload = {}) {
    const response = await fetch(WEB_ROOT + url, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(payload)
    });
    return this.handleResponse(response);
  }

  static async delete(url) {
    const response = await fetch(WEB_ROOT + url, {
      method: 'DELETE'
    });
    return this.handleResponse(response);
  }
}
