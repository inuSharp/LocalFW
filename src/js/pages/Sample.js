class Sample {
  static async start() {
    const dataString = await Api.get('/api/sample/string');
    console.log('dataString', dataString);
    const dataArray = await Api.get('/api/sample/array');
    console.log('dataArray', dataArray);
  }
}
