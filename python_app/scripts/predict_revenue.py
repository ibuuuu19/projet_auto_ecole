import numpy as np
from sklearn.linear_model import LinearRegression

def predict():
    revenus = [693585, 542929, 809678, 596972]

    X = np.arange(len(revenus)).reshape(-1, 1)
    y = np.array(revenus)

    model = LinearRegression()
    model.fit(X, y)

    next_month = np.array([[len(revenus)]])
    prediction = int(model.predict(next_month)[0])

    return prediction


if __name__ == "__main__":
    print(predict())

