
const abortController = new AbortController();
const abortSignal = abortController.signal;

/**
 * fetch 请求封装
 * @param {String} url 请求地址
 * @param {Object} options 请求配置 {method, headers, body, signal}
 * @returns 
 */
async function fetchRequest(url, options={method: "GET", headers: {"Content-Type": "application/json;charset=UTF-8",}}) {
  try {
    //
    const response = await fetch(url, options);
    // 请求完成
    if (!response.ok || response.status !== 200) {
      //失败
      throw new Error(`HTTP error! status: ${response.status}; error: ${response.message}`);
    }
    //const reader = response.body.getReader();
    const data = await response.json();
    console.log("请求成功，接收到数据:", data);
    return data;
  } catch (error) {
    // 检查错误是否是 AbortError
    if (error.name === 'AbortError') {
      console.log(`请求已被取消: ${url}`);
      // 可以选择在这里不抛出错误，或者抛出更具体的错误
      throw new Error(`请求被取消: ${url}`);
    } else {
      // 其他类型的错误 (例如网络错误)
      console.error(`请求发生错误: ${url}`, error);
      throw error; // 重新抛出其他错误
    }
  }
}

// 中断请求方法
function abortFetch() {
  abortController && abortController.abort();
}
